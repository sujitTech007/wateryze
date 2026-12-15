<?php

namespace App\Http\Controllers;

use App\Mail\EmailOtp;
use App\Mail\WelcomeUser;
use App\Models\Admin;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AuthController extends Controller
{
    private const STATIC_TEST_OTP = '1234';

    private const OTP_SESSION_KEY = 'auth_otp';

    private const PENDING_REGISTRATION_SESSION_KEY = 'pending_registration';

    public function showLoginForm(Request $request): View
    {
        return view('login', ['planId' => $request->integer('plan_id') ?: null]);
    }

    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendPasswordResetOtp(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $request->session()->forget('password_reset_verified');
        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return back()->withErrors(['email' => 'No account was found with this email address.']);
        }

        $this->clearOtpChallenge($request);
        $request->session()->forget([
            self::PENDING_REGISTRATION_SESSION_KEY,
            'password_reset_verified',
        ]);

        try {
            $this->sendOtp(
                $request,
                'password_reset',
                $user->email,
                $user->first_name ?: $user->name,
            );
        } catch (TransportExceptionInterface $exception) {
            $this->clearOtpChallenge($request);
            Log::error('Password reset verification email could not be delivered.', [
                'email' => $user->email,
                'reason' => $exception->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'We could not send a verification code. Please try again.'])
                ->onlyInput('email');
        }

        return redirect()->route('otp.show')
            ->with('status', 'We sent a password reset code to '.$user->email.'.');
    }

    public function showResetPasswordForm(Request $request): View|RedirectResponse
    {
        $verifiedReset = $request->session()->get('password_reset_verified');

        if (! is_array($verifiedReset) || $verifiedReset['expires_at'] <= now()->timestamp) {
            $request->session()->forget('password_reset_verified');

            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Verify your email code before changing your password.']);
        }

        return view('auth.reset-password', ['email' => $verifiedReset['email']]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $verifiedReset = $request->session()->get('password_reset_verified');

        if (! is_array($verifiedReset) || $verifiedReset['expires_at'] <= now()->timestamp) {
            $request->session()->forget('password_reset_verified');

            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Verify your email code before changing your password.']);
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $user = User::where('email', $verifiedReset['email'])->first();

        if (! $user) {
            $request->session()->forget('password_reset_verified');

            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'This account could not be found. Request a new reset code.']);
        }

        $user->forceFill(['password' => Hash::make($validated['password'])])->save();
        $request->session()->forget('password_reset_verified');

        return redirect()->route('login')
            ->with('status', 'Your password has been changed. Please sign in with your new password.');
    }

    public function login(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'plan_id' => [
                'nullable',
                'integer',
                Rule::exists('subscription_plans', 'id')->where('status', 'active'),
            ],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (Admin::where('email', $credentials['email'])->exists()
            || ! $user
            || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        try {
            $this->sendOtp(
                $request,
                'login',
                $user->email,
                $user->first_name ?: $user->name,
                [
                    'user_id' => $user->id,
                    'remember' => $request->boolean('remember'),
                    'plan_id' => $credentials['plan_id'] ?? null,
                ],
            );
        } catch (TransportExceptionInterface $exception) {
            $this->clearOtpChallenge($request);
            Log::error('Login verification email could not be delivered.', [
                'email' => $user->email,
                'reason' => $exception->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'We could not send your verification code. Please try again.'])
                ->onlyInput('email');
        }

        return redirect()->route('otp.show')
            ->with('status', 'We sent a 4-digit sign-in code to '.$user->email.'.');
    }

    public function showRegistrationForm(Request $request): View
    {
        return view('signup', ['planId' => $request->integer('plan_id') ?: null]);
    }

    public function register(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email:rfc',
                'regex:/^[^@\s]+@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])$/',
                'max:255',
                'unique:users,email',
                'unique:admins,email',
            ],
            'country_code' => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,2}$/'],
            'phone_country' => ['nullable', 'string', 'regex:/^[a-z]{2}$/'],
            'phone' => [
                'required',
                'string',
                'regex:/^[0-9]{10}$/',
            ],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
            'plan_id' => [
                'nullable',
                'integer',
                Rule::exists('subscription_plans', 'id')->where('status', 'active'),
            ],
        ], [
            'email.regex' => 'Enter a valid email address with a domain, for example name@example.com.',
            'phone.regex' => 'Enter exactly 10 digits for your phone number.',
        ]);

        if ($this->phoneNumberAlreadyRegistered($validated['country_code'], $validated['phone'])) {
            return back()
                ->withErrors(['phone' => 'This mobile number has already been used.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $request->session()->put(self::PENDING_REGISTRATION_SESSION_KEY, [
            'name' => $validated['first_name'].' '.$validated['last_name'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'country_code' => $validated['country_code'],
            'phone_country' => $validated['phone_country'] ?? null,
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'plan_id' => $validated['plan_id'] ?? null,
        ]);

        try {
            $this->sendOtp(
                $request,
                'signup',
                $validated['email'],
                $validated['first_name'],
            );
        } catch (TransportExceptionInterface $exception) {
            $this->clearOtpChallenge($request);
            $request->session()->forget([
                self::PENDING_REGISTRATION_SESSION_KEY,
            ]);
            Log::error('Signup verification email could not be delivered.', [
                'email' => $validated['email'],
                'reason' => $exception->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'We could not send your verification code. Please try again.'])
                ->onlyInput('first_name', 'last_name', 'email', 'phone', 'country_code', 'phone_country');
        }

        return redirect()->route('otp.show')
            ->with('status', 'We sent a 4-digit verification code to '.$validated['email'].'.');
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $challenge = $request->session()->get(self::OTP_SESSION_KEY);

        if (! is_array($challenge)) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your verification session expired. Please sign in again.']);
        }

        return view('auth.verify-otp', [
            'email' => $challenge['email'],
            'purpose' => $challenge['purpose'],
            'resendAvailableAt' => $challenge['resend_available_at'],
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otp' => ['required', 'digits:4'],
        ], [
            'otp.required' => 'Enter the 4-digit code sent to your email.',
            'otp.digits' => 'The verification code must be exactly 4 digits.',
        ]);

        $challenge = $request->session()->get(self::OTP_SESSION_KEY);

        if (! is_array($challenge)) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your verification session expired. Please sign in again.']);
        }

        $otp = Otp::query()
            ->whereKey($challenge['otp_id'])
            ->where('email', $challenge['email'])
            ->where('purpose', $challenge['purpose'])
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            return back()->withErrors(['otp' => 'This code has expired. Request a new code and try again.']);
        }

        if (! Hash::check($validated['otp'], $otp->otp)
            && ! $this->isStaticTestOtp($validated['otp'])) {
            $otp->increment('attempts');

            if ($otp->fresh()->attempts >= 5) {
                $this->clearOtpChallenge($request);
                $request->session()->forget(self::PENDING_REGISTRATION_SESSION_KEY);

                return redirect()->route($this->otpStartRoute($challenge['purpose']))
                    ->withErrors(['email' => 'Too many incorrect codes. Please start again to get a new code.']);
            }

            return back()->withErrors([
                'otp' => 'That code is incorrect. Check your email and try again.',
            ]);
        }

        $otp->delete();
        $request->session()->forget(self::OTP_SESSION_KEY);

        if ($challenge['purpose'] === 'password_reset') {
            $request->session()->put('password_reset_verified', [
                'email' => $challenge['email'],
                'expires_at' => now()->addMinutes(10)->timestamp,
            ]);

            return redirect()->route('password.reset.form');
        }

        if ($challenge['purpose'] === 'signup') {
            $registration = $request->session()->pull(self::PENDING_REGISTRATION_SESSION_KEY);

            if (! is_array($registration)
                || User::where('email', $registration['email'])->exists()
                || Admin::where('email', $registration['email'])->exists()) {
                $request->session()->forget(self::PENDING_REGISTRATION_SESSION_KEY);

                return redirect()->route('signup')
                    ->withErrors(['email' => 'This email address is already registered. Please sign in instead.']);
            }

            if ($this->phoneNumberAlreadyRegistered($registration['country_code'], $registration['phone'])) {
                return redirect()->route('signup')
                    ->withErrors(['phone' => 'This mobile number has already been used.']);
            }

            $planId = $registration['plan_id'];
            unset($registration['plan_id']);

            $user = User::create([
                ...$registration,
                'email_verified_at' => now(),
            ]);

            try {
                Mail::to($user->email)->send(new WelcomeUser($user));
            } catch (TransportExceptionInterface $exception) {
                Log::error('Welcome email could not be delivered after registration.', [
                    'user_id' => $user->id,
                    'reason' => $exception->getMessage(),
                ]);
                $request->session()->flash(
                    'warning',
                    'Your account was created, but we could not send the welcome email. Please contact support if needed.',
                );
            }

            return $this->completeLogin($request, $user, $planId, false, true);
        }

        $user = User::find($challenge['user_id']);

        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'We could not verify this sign-in. Please log in again.']);
        }

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $this->completeLogin(
            $request,
            $user,
            $challenge['plan_id'],
            $challenge['remember'],
            false,
        );
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $challenge = $request->session()->get(self::OTP_SESSION_KEY);

        if (! is_array($challenge)) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your verification session expired. Please sign in again.']);
        }

        if ($challenge['resends'] >= 3) {
            return back()->withErrors(['otp' => 'You have requested too many codes. Please start again.']);
        }

        if ($challenge['resend_available_at'] > now()->timestamp) {
            return back()->withErrors(['otp' => 'Please wait one minute before requesting another code.']);
        }

        $name = $challenge['name'];
        $email = $challenge['email'];
        $purpose = $challenge['purpose'];
        $resends = $challenge['resends'] + 1;
        unset($challenge['otp_id'], $challenge['resend_available_at']);
        $challenge['resends'] = $resends;

        try {
            $this->sendOtp($request, $purpose, $email, $name, $challenge);
        } catch (TransportExceptionInterface $exception) {
            $this->clearOtpChallenge($request);
            $request->session()->forget([
                self::PENDING_REGISTRATION_SESSION_KEY,
            ]);
            Log::error('Resent verification email could not be delivered.', [
                'email' => $email,
                'reason' => $exception->getMessage(),
            ]);

            return redirect()->route($this->otpStartRoute($purpose))
                ->withErrors(['email' => 'We could not send a new verification code. Please try again.']);
        }

        return redirect()->route('otp.show')
            ->with('status', 'A new verification code was sent to '.$email.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flash('status', 'You have been signed out.');

        return redirect()->route('login');
    }

    private function sendOtp(
        Request $request,
        string $purpose,
        string $email,
        string $name,
        array $context = [],
    ): void {
        $code = (string) random_int(1000, 9999);
        Otp::query()->where('expires_at', '<=', now())->delete();
        Otp::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->delete();

        $otp = Otp::create([
            'email' => $email,
            'otp' => Hash::make($code),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
        ]);

        $request->session()->put(self::OTP_SESSION_KEY, array_merge([
            'purpose' => $purpose,
            'email' => $email,
            'name' => $name,
            'otp_id' => $otp->id,
            'resends' => 0,
            'resend_available_at' => now()->addMinute()->timestamp,
        ], $context));

        Mail::to($email)->send(new EmailOtp($name, $code, $purpose));
    }

    private function isStaticTestOtp(string $code): bool
    {
        return app()->environment(['local', 'testing'])
            && hash_equals(self::STATIC_TEST_OTP, $code);
    }

    private function phoneNumberAlreadyRegistered(string $countryCode, string $phone): bool
    {
        $normalizedPhone = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '(', ''), ')', ''), '.', '')";

        return User::query()
            ->where(function ($query) use ($countryCode): void {
                $query->where('country_code', $countryCode)
                    ->orWhereNull('country_code');
            })
            ->whereRaw($normalizedPhone.' = ?', [$phone])
            ->exists();
    }

    private function clearOtpChallenge(Request $request): void
    {
        $challenge = $request->session()->get(self::OTP_SESSION_KEY);

        if (is_array($challenge) && isset($challenge['otp_id'])) {
            Otp::query()->whereKey($challenge['otp_id'])->delete();
        }

        $request->session()->forget(self::OTP_SESSION_KEY);
    }

    private function otpStartRoute(string $purpose): string
    {
        if ($purpose === 'signup') {
            return 'signup';
        }

        if ($purpose === 'password_reset') {
            return 'password.forgot';
        }

        return 'login';
    }

    private function completeLogin(
        Request $request,
        User $user,
        ?int $planId,
        bool $remember,
        bool $isSignup,
    ): RedirectResponse {
        Auth::guard('admin')->logout();
        Auth::guard('web')->login($user, $remember);
        $request->session()->regenerate();
        $request->session()->flash(
            'status',
            $isSignup ? 'Your account has been verified and created successfully.' : 'You are now signed in.',
        );

        return $planId
            ? redirect()->route('subscription', ['plan_id' => $planId])
            : redirect()->route('user.dashboard');
    }
}
