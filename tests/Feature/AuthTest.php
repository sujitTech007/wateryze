<?php

namespace Tests\Feature;

use App\Mail\EmailOtp;
use App\Mail\WelcomeUser;
use App\Models\Admin;
use App\Models\Otp;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\Feature\Concerns\CreatesPaidSubscription;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use CreatesPaidSubscription;
    use RefreshDatabase;

    public function test_registration_validates_input_creates_user_and_signs_them_in(): void
    {
        Mail::fake();

        $response = $this->post(route('signup.store'), [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => '  TAYLOR@example.com ',
            'role' => 'admin',
            'country_code' => '+1',
            'phone_country' => 'ca',
            'phone' => '5551234567',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'terms' => '1',
        ]);
        $response->assertRedirect(route('otp.show'))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();

        $code = null;
        Mail::assertSent(EmailOtp::class, function (EmailOtp $mail) use (&$code): bool {
            $code = $mail->code;

            return $mail->hasTo('taylor@example.com')
                && $mail->purpose === 'signup'
                && preg_match('/^\d{4}$/', $mail->code) === 1
                && str_contains($mail->render(), $mail->code);
        });
        $storedOtp = Otp::where('email', 'taylor@example.com')->firstOrFail();
        $this->assertNotSame($code, $storedOtp->otp);
        $this->assertTrue(Hash::check($code, $storedOtp->otp));

        $this->get(route('otp.show'))
            ->assertOk()
            ->assertSee('Verify your email')
            ->assertSee('name="otp"', false);

        $this->post(route('otp.verify'), ['otp' => $code])
            ->assertRedirect('/user/dashboard')
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'taylor@example.com')->firstOrFail();
        $this->assertDatabaseCount('otps', 0);
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertSame('Taylor Example', $user->name);
        $this->assertSame('Taylor', $user->first_name);
        $this->assertSame('Example', $user->last_name);
        $this->assertSame('+1', $user->country_code);
        $this->assertSame('ca', $user->phone_country);
        $this->assertSame('5551234567', $user->phone);
        $this->assertSame('+1 5551234567', $user->full_phone);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('A-strong-password-123', $user->password));
        $this->get('/user/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Welcome to your dashboard')
            ->assertSee('Your account has been verified and created successfully.');
        Mail::assertSent(WelcomeUser::class, function (WelcomeUser $mail) use ($user): bool {
            return $mail->hasTo($user->email)
                && $mail->customer->is($user)
                && str_contains($mail->render(), 'Open your dashboard');
        });
    }

    public function test_static_test_otp_can_verify_a_registration_without_replacing_the_real_otp(): void
    {
        Mail::fake();

        $this->post(route('signup.store'), [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => 'static-otp@example.com',
            'country_code' => '+1',
            'phone' => '5551234567',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'terms' => '1',
        ])->assertRedirect(route('otp.show'));

        $sentCode = Mail::sent(EmailOtp::class)->first()->code;
        $otp = Otp::where('email', 'static-otp@example.com')->firstOrFail();
        $this->assertTrue(Hash::check($sentCode, $otp->otp));

        $otp->update(['otp' => Hash::make('5678')]);

        $this->post(route('otp.verify'), ['otp' => '1234'])
            ->assertRedirect('/user/dashboard')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticated();
        $this->assertDatabaseCount('otps', 0);
        $this->assertDatabaseHas('users', ['email' => 'static-otp@example.com']);
    }

    public function test_static_test_otp_is_rejected_outside_local_and_testing_environments(): void
    {
        Mail::fake();

        $this->post(route('signup.store'), [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => 'production-otp@example.com',
            'country_code' => '+1',
            'phone' => '5551234567',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'terms' => '1',
        ])->assertRedirect(route('otp.show'));

        Otp::where('email', 'production-otp@example.com')
            ->firstOrFail()
            ->update(['otp' => Hash::make('5678')]);

        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->app['env'] = 'production';
        $this->from(route('otp.show'))
            ->post(route('otp.verify'), ['otp' => '1234'])
            ->assertRedirect(route('otp.show'))
            ->assertSessionHasErrors('otp');

        $this->assertGuest();
        $this->assertDatabaseHas('otps', [
            'email' => 'production-otp@example.com',
            'attempts' => 1,
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'production-otp@example.com']);
    }

    public function test_guest_cannot_access_user_dashboard(): void
    {
        $this->get('/user/dashboard')
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_dashboard_pages_are_reachable_by_named_routes(): void
    {
        $user = User::factory()->create();
        $this->createPaidSubscription($user);
        $this->actingAs($user);

        $routes = [
            'user.dashboard',
            'user.water-monitoring',
            'user.water-monitoring.apis.create',
            'user.chemical-kits.index',
            'user.chemical-kits.create',
            'user.compliance',
            'user.audit-report',
            'user.schedule',
            'user.reports.index',
            'user.reports.view',
            'user.site-locations',
            'user.notifications',
            'user.profile',
            'user.settings',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_water_monitoring_requires_a_successful_premium_payment(): void
    {
        $user = User::factory()->create();
        $basicPlan = SubscriptionPlan::query()->where('water_monitoring_enabled', false)->firstOrFail();
        $attempt = $user->paymentAttempts()->create([
            'subscription_plan_id' => $basicPlan->id,
            'amount_cents' => (int) round((float) $basicPlan->amount * 100),
            'currency' => 'CAD',
            'billing_cycle' => 'monthly',
            'plan_snapshot' => ['water_monitoring_enabled' => false],
            'status' => 'pending',
        ]);
        $user->subscriptions()->create([
            'payment_attempt_id' => $attempt->id,
            'stripe_subscription_id' => 'sub_basic_'.$user->id,
            'water_monitoring_enabled' => true,
            'subscription_plan_id' => $basicPlan->id,
            'billing_cycle' => 'monthly',
            'amount' => $basicPlan->amount,
            'start_date' => today(),
            'status' => 'active',
        ]);
        $this->actingAs($user);

        $this->get(route('user.water-monitoring'))
            ->assertRedirect(route('user.subscription'))
            ->assertSessionHasErrors('subscription');
    }

    public function test_login_and_registration_pages_render_working_forms(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertSee(route('password.forgot'), false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('fas fa-eye', false)
            ->assertSee('name="remember"', false);

        $this->get(route('signup'))
            ->assertOk()
            ->assertSee('action="'.route('signup.store').'"', false)
            ->assertSee('toast-notifications.js', false)
            ->assertSee('name="first_name"', false)
            ->assertSee('name="last_name"', false)
            ->assertSee('name="country_code"', false)
            ->assertSee('name="phone_country"', false)
            ->assertSee('intl-tel-input@25.15.1', false)
            ->assertSee('country-phone.js', false)
            ->assertSee('name="phone"', false)
            ->assertSee('type="tel"', false)
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('maxlength="10"', false)
            ->assertSee('id="email-error"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('uppercase letter, a lowercase letter, a number, and a symbol')
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false)
            ->assertSee('fas fa-eye', false);

        $this->get(route('password.forgot'))
            ->assertOk()
            ->assertSee('action="'.route('password.forgot.send').'"', false)
            ->assertSee('name="email"', false);
    }

    public function test_user_can_reset_password_after_verifying_email_otp(): void
    {
        Mail::fake();
        $this->withoutMiddleware(ThrottleRequests::class);
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => Hash::make('old-password-123'),
        ]);

        $this->post(route('password.forgot.send'), [
            'email' => ' MEMBER@example.com ',
        ])->assertRedirect(route('otp.show'));

        $code = null;
        Mail::assertSent(EmailOtp::class, function (EmailOtp $mail) use ($user, &$code): bool {
            $code = $mail->code;

            return $mail->hasTo($user->email)
                && $mail->purpose === 'password_reset'
                && str_contains($mail->render(), 'verify your email before changing');
        });
        $this->assertDatabaseHas('otps', [
            'email' => $user->email,
            'purpose' => 'password_reset',
        ]);

        $this->get(route('otp.show'))
            ->assertOk()
            ->assertSee('Verify password reset');
        $this->from(route('otp.show'))
            ->post(route('otp.verify'), ['otp' => '0000'])
            ->assertRedirect(route('otp.show'))
            ->assertSessionHasErrors('otp');
        $this->assertGuest();

        $this->post(route('otp.verify'), ['otp' => $code])
            ->assertRedirect(route('password.reset.form'));
        $this->assertDatabaseCount('otps', 0);

        $this->get(route('password.reset.form'))
            ->assertOk()
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('uppercase letter, a lowercase letter, a number, and a symbol');

        $this->from(route('password.reset.form'))
            ->post(route('password.reset.update'), [
                'password' => 'new-password-456',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('password.reset.form'))
            ->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('old-password-123', $user->fresh()->password));

        $this->from(route('password.reset.form'))
            ->post(route('password.reset.update'), [
                'password' => 'weak-password-123',
                'password_confirmation' => 'weak-password-123',
            ])
            ->assertRedirect(route('password.reset.form'))
            ->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('old-password-123', $user->fresh()->password));

        $this->post(route('password.reset.update'), [
            'password' => 'New-password-456!',
            'password_confirmation' => 'New-password-456!',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Your password has been changed. Please sign in with your new password.');

        $this->assertTrue(Hash::check('New-password-456!', $user->fresh()->password));
        $this->assertFalse(Hash::check('old-password-123', $user->fresh()->password));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'New-password-456!',
        ])->assertRedirect(route('otp.show'));
    }

    public function test_password_reset_does_not_send_code_for_unknown_email(): void
    {
        Mail::fake();

        $this->from(route('password.forgot'))
            ->post(route('password.forgot.send'), ['email' => 'unknown@example.com'])
            ->assertRedirect(route('password.forgot'))
            ->assertSessionHasErrors('email');

        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('otps', 0);
    }

    public function test_registration_rejects_invalid_or_duplicate_data(): void
    {
        User::factory()->create(['email' => 'already@example.com']);

        $response = $this->from(route('signup'))->post(route('signup.store'), [
            'first_name' => '',
            'last_name' => 'Example',
            'email' => 'ALREADY@example.com',
            'country_code' => '1',
            'phone' => 'invalid',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertRedirect(route('signup'))
            ->assertSessionHasErrors(['first_name', 'email', 'country_code', 'phone', 'password', 'terms']);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
        $this->get(route('signup'))->assertSee('data-toast-errors', false);
    }

    public function test_registration_requires_a_valid_email_and_exactly_ten_phone_digits(): void
    {
        Mail::fake();

        $registration = [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => 'taylor@example.com',
            'country_code' => '+1',
            'phone' => '5551234567',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'terms' => '1',
        ];

        foreach ([
            ['email', 'taylor@localhost'],
            ['phone', '123456789'],
            ['phone', '12345678901'],
            ['phone', '12345abc90'],
        ] as [$field, $value]) {
            $this->from(route('signup'))
                ->post(route('signup.store'), [
                    ...$registration,
                    $field => $value,
                ])
                ->assertRedirect(route('signup'))
                ->assertSessionHasErrors($field);
        }

        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('otps', 0);
    }

    public function test_registration_rejects_a_phone_number_already_used_with_the_same_country_code(): void
    {
        Mail::fake();
        User::factory()->create([
            'country_code' => '+1',
            'phone' => '(555) 123-4567',
        ]);

        $this->from(route('signup'))
            ->post(route('signup.store'), [
                'first_name' => 'Taylor',
                'last_name' => 'Example',
                'email' => 'new-user@example.com',
                'country_code' => '+1',
                'phone' => '5551234567',
                'password' => 'A-strong-password-123',
                'password_confirmation' => 'A-strong-password-123',
                'terms' => '1',
            ])
            ->assertRedirect(route('signup'))
            ->assertSessionHasErrors('phone')
            ->assertSessionHas('errors', fn ($errors) => $errors->first('phone') === 'This mobile number has already been used.');

        $this->get(route('signup'))
            ->assertSee('This mobile number has already been used.')
            ->assertSee('name="phone"', false);

        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('otps', 0);
    }

    public function test_registration_rechecks_phone_uniqueness_when_signup_otp_is_verified(): void
    {
        Mail::fake();
        $this->post(route('signup.store'), [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => 'pending-user@example.com',
            'country_code' => '+1',
            'phone' => '5551234567',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'terms' => '1',
        ])->assertRedirect(route('otp.show'));

        $code = null;
        Mail::assertSent(EmailOtp::class, function (EmailOtp $mail) use (&$code): bool {
            $code = $mail->code;

            return $mail->purpose === 'signup';
        });

        User::factory()->create([
            'country_code' => '+1',
            'phone' => '(555) 123-4567',
        ]);

        $this->post(route('otp.verify'), ['otp' => $code])
            ->assertRedirect(route('signup'))
            ->assertSessionHasErrors('phone')
            ->assertSessionHas('errors', fn ($errors) => $errors->first('phone') === 'This mobile number has already been used.');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_passwords_missing_required_character_types(): void
    {
        Mail::fake();
        $this->withoutMiddleware(ThrottleRequests::class);

        $registration = [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => 'taylor@example.com',
            'country_code' => '+1',
            'phone' => '5551234567',
            'terms' => '1',
        ];

        $weakPasswords = [
            'lowercase123!' => 'must contain at least one uppercase and one lowercase letter',
            'UPPERCASE123!' => 'must contain at least one uppercase and one lowercase letter',
            'Uppercase!' => 'must contain at least one number',
            'Uppercase123' => 'must contain at least one symbol',
        ];

        foreach ($weakPasswords as $weakPassword => $errorMessage) {
            $this->from(route('signup'))
                ->post(route('signup.store'), [
                    ...$registration,
                    'password' => $weakPassword,
                    'password_confirmation' => $weakPassword,
                ])
                ->assertRedirect(route('signup'))
                ->assertSessionHasErrors('password');

            $this->get(route('signup'))
                ->assertSee($errorMessage);
        }

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('otps', 0);
        Mail::assertNothingOutgoing();
    }

    public function test_registration_does_not_create_an_account_when_otp_email_delivery_fails(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('taylor@example.com')
            ->andReturn(new class
            {
                public function send(EmailOtp $mail): void
                {
                    throw new TransportException('Mail server unavailable');
                }
            });

        $this->from(route('signup'))->post(route('signup.store'), [
            'first_name' => 'Taylor',
            'last_name' => 'Example',
            'email' => 'taylor@example.com',
            'country_code' => '+1',
            'phone' => '5551234567',
            'password' => 'A-strong-password-123',
            'password_confirmation' => 'A-strong-password-123',
            'terms' => '1',
        ])->assertRedirect(route('signup'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'taylor@example.com']);
        $this->assertDatabaseCount('otps', 0);
        $this->assertGuest();
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => ' MEMBER@example.com ',
            'password' => 'correct-password',
            'remember' => '1',
        ])->assertRedirect(route('otp.show'));

        $this->assertGuest();
        $code = null;
        Mail::assertSent(EmailOtp::class, function (EmailOtp $mail) use ($user, &$code): bool {
            $code = $mail->code;

            return $mail->hasTo($user->email)
                && $mail->purpose === 'login';
        });

        $this->get(route('otp.show'))->assertOk();
        $this->from(route('otp.show'))->post(route('otp.verify'), ['otp' => '0000'])
            ->assertRedirect(route('otp.show'))
            ->assertSessionHasErrors('otp');
        $this->assertDatabaseHas('otps', ['email' => $user->email, 'attempts' => 1]);
        $this->assertGuest();

        $this->post(route('otp.verify'), ['otp' => $code])
            ->assertRedirect('/user/dashboard');

        $this->assertDatabaseCount('otps', 0);
        $this->assertAuthenticatedAs($user);
        $this->get('/user/dashboard')
            ->assertOk()
            ->assertSee('You are now signed in.');

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->get(route('home'))->assertSee('You have been signed out.');
    }

    public function test_login_rejects_incorrect_credentials(): void
    {
        Mail::fake();
        User::factory()->create([
            'email' => 'member@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'member@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        Mail::assertNothingOutgoing();
    }

    public function test_expired_login_code_can_be_resent_and_verified(): void
    {
        Mail::fake();
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('otp.show'));

        $originalCode = Mail::sent(EmailOtp::class)->first()->code;
        $this->assertDatabaseCount('otps', 1);
        $this->travel(11)->minutes();

        $this->from(route('otp.show'))
            ->post(route('otp.verify'), ['otp' => $originalCode])
            ->assertRedirect(route('otp.show'))
            ->assertSessionHasErrors('otp');
        $this->assertGuest();

        $this->post(route('otp.resend'))
            ->assertRedirect(route('otp.show'));

        $this->assertCount(2, Mail::sent(EmailOtp::class));
        $this->assertDatabaseCount('otps', 1);
        $newCode = Mail::sent(EmailOtp::class)->last()->code;
        $this->post(route('otp.verify'), ['otp' => $newCode])
            ->assertRedirect('/user/dashboard');

        $this->assertDatabaseCount('otps', 0);
        $this->assertAuthenticatedAs($user);
    }

    public function test_five_incorrect_codes_invalidate_the_otp(): void
    {
        Mail::fake();
        $this->withoutMiddleware(ThrottleRequests::class);
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('otp.show'));
        $this->get(route('otp.show'))->assertOk();

        for ($attempt = 1; $attempt < 5; $attempt++) {
            $this->from(route('otp.show'))
                ->post(route('otp.verify'), ['otp' => '0000'])
                ->assertRedirect(route('otp.show'))
                ->assertSessionHasErrors('otp');
        }

        $this->from(route('otp.show'))
            ->post(route('otp.verify'), ['otp' => '0000'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('otps', 0);
        $this->assertGuest();
    }

    public function test_authentication_middleware_protects_guest_and_logout_routes(): void
    {
        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('user.dashboard'))
            ->assertRedirect(route('login'));
        $this->get(route('user.water-monitoring'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());

        $this->get(route('login'))
            ->assertRedirect(route('home'));
        $this->get(route('signup'))
            ->assertRedirect(route('home'));
        $this->post(route('login.store'), [])
            ->assertRedirect(route('home'));
        $this->post(route('signup.store'), [])
            ->assertRedirect(route('home'));
    }

    public function test_admin_has_a_separate_login_table_guard_and_dashboard(): void
    {
        $admin = Admin::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin-password-123'),
        ]);

        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('action="'.route('admin.login.store').'"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password-123',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->post(route('admin.login.store'), [
            'email' => ' ADMIN@example.com ',
            'password' => 'admin-password-123',
        ])->assertRedirect(route('admin.index'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/admin')->assertOk()->assertViewIs('admin.index');
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.index'));
        $this->assertGuest('web');

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }
}
