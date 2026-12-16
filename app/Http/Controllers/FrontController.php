<?php

namespace App\Http\Controllers;

use App\Mail\ContactUsConfirmation;
use App\Mail\NewsletterSubscriptionConfirmation;
use App\Mail\ServiceRequestConfirmation;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\ServiceRequest;
use App\Models\SubscriptionPlan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class FrontController extends Controller
{
    private const CONTACT_INDUSTRIES = [
        'spa' => 'Spas',
        'winery' => 'Wineries',
        'brewery' => 'Breweries',
        'fmcg_manufacturer' => 'FMCG manufacturers',
    ];

    public function home(): View
    {
        return view('index', [
            'plans' => SubscriptionPlan::query()
                ->where('status', 'active')
                ->orderBy('amount')
                ->get(),
            'faqs' => $this->faqItems(),
        ]);
    }

    public function about(): View
    {
        return view('about');
    }
    
  public function solution(): View
    {
        return view('solution');
    }
    public function service(): View
    {
        return view('service');
    }

    public function submitServiceRequest(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'business_name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', 'max:40'],
            'service_interest' => ['required', Rule::in(array_keys(ServiceRequest::SERVICE_OPTIONS))],
            'request_type' => ['required', Rule::in(array_keys(ServiceRequest::REQUEST_TYPE_OPTIONS))],
            'location' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        unset($data['consent']);
        $data['consented_at'] = now();

        $serviceRequest = ServiceRequest::query()->create($data);

        try {
            Mail::to($serviceRequest->email)->send(new ServiceRequestConfirmation($serviceRequest));
            $serviceRequest->forceFill(['confirmation_sent_at' => now()])->save();
        } catch (TransportExceptionInterface $exception) {
            Log::error('Service request confirmation email could not be delivered.', [
                'service_request_id' => $serviceRequest->id,
                'email' => $serviceRequest->email,
                'reason' => $exception->getMessage(),
            ]);

            return redirect()->route('service')->with(
                'warning',
                'Your request was received, but we could not send the confirmation email. Our team can still follow up using the details you provided.',
            );
        }

        return redirect()->route('service')->with(
            'success',
            'Thank you, '.$serviceRequest->name.'. Your service request was received, and a confirmation email has been sent to '.$serviceRequest->email.'.',
        );
    }

    public function industry(): View
    {
        return view('industry');
    }

    public function subscription(Request $request): View
    {
        return view('subscription', [
            'plans' => SubscriptionPlan::query()
                ->where('status', 'active')
                ->orderBy('amount')
                ->get(),
            'selectedPlanId' => $request->integer('plan_id'),
        ]);
    }

    public function contact(Request $request): View
    {
        $left = random_int(1, 9);
        $right = random_int(1, 9);
        $request->session()->put('contact_captcha', [
            'answer' => $left + $right,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return view('contact', [
            'contactIndustries' => self::CONTACT_INDUSTRIES,
            'captchaQuestion' => $left.' + '.$right,
        ]);
    }

    public function subscribeNewsletter(Request $request): JsonResponse|RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:254', 'unique:newsletter_subscribers,email'],
        ], [
            'email.unique' => 'This email is already subscribed.',
        ]);

        $subscriber = NewsletterSubscriber::query()->create([
            'email' => $validated['email'],
            'subscribed_at' => now(),
        ]);

        try {
            Mail::to($subscriber->email)->send(new NewsletterSubscriptionConfirmation($subscriber->email));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Newsletter subscription confirmation email could not be delivered.', [
                'newsletter_subscriber_id' => $subscriber->id,
                'email' => $subscriber->email,
                'reason' => $exception->getMessage(),
            ]);

            $message = 'Your email was saved, but we could not send a confirmation email. Please contact info@wateryze.com if you need help.';
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'warning',
                    'message' => $message,
                ]);
            }

            return back()->with(
                'warning',
                $message,
            );
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Thank you for subscribing',
            ]);
        }

        return back()->with('success', 'Thank you for subscribing');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $captcha = $request->session()->pull('contact_captcha');
        $contact = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'business_type' => ['required', Rule::in(array_keys(self::CONTACT_INDUSTRIES))],
            'country_code' => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,2}$/'],
            'phone_country' => ['nullable', 'string', 'regex:/^[a-z]{2}$/'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{4,15}$/'],
            'message' => ['required', 'string', 'max:2000'],
            'captcha_answer' => ['required', 'integer', 'between:2,18'],
        ]);

        if (! is_array($captcha)
            || ($captcha['expires_at'] ?? 0) <= now()->timestamp
            || ! hash_equals((string) ($captcha['answer'] ?? ''), (string) $contact['captcha_answer'])) {
            return redirect()->route('contact')
                ->withErrors(['captcha_answer' => 'The answer is incorrect or expired. Please try again.'])
                ->withInput($request->except('captcha_answer'));
        }

        $contactMessage = ContactMessage::query()->create([
            'name' => $contact['username'],
            'email' => $contact['email'],
            'business_type' => self::CONTACT_INDUSTRIES[$contact['business_type']],
            'phone' => $contact['phone'],
            'country_code' => $contact['country_code'],
            'message' => $contact['message'],
        ]);

        try {
            Mail::to($contact['email'])->send(new ContactUsConfirmation(
                name: $contact['username'],
                email: $contact['email'],
                businessType: $contactMessage->business_type,
                phone: $contact['country_code'].' '.$contact['phone'],
                contactMessage: $contact['message'],
            ));
            $contactMessage->forceFill(['confirmation_sent_at' => now()])->save();
        } catch (TransportExceptionInterface $exception) {
            Log::error('Contact confirmation email could not be delivered.', [
                'contact_message_id' => $contactMessage->id,
                'email' => $contact['email'],
                'reason' => $exception->getMessage(),
            ]);

            return redirect()->route('contact')->with(
                'warning',
                'Your message was received, but we could not send a confirmation email. Our team can still follow up using the details you provided.',
            );
        }

        return redirect()->route('contact')->with(
            'success',
            'Thank you for contacting Wateryze. We have sent a confirmation email to '.$contact['email'].'.',
        );
    }

    public function terms(): View
    {
        return view('terms-condition');
    }

    public function privacy(): View
    {
        return view('privacy-policy');
    }

    public function faq(): View
    {
        return view('faq', [
            'faqs' => $this->faqItems(),
        ]);
    }

    private function faqItems(): array
    {
        return [
            [
                'question' => 'What is Wateryze?',
                'answer' => 'Wateryze helps businesses manage wastewater treatment and compliance with subscription-based services that may include pre-calibrated kits, water monitoring, reporting tools, and expert support.',
            ],
            [
                'question' => 'What is included in a subscription plan?',
                'answer' => 'Plan features vary. Review the current plan details on our subscription page to see the services and features included with each option.',
            ],
            [
                'question' => 'Does every plan include water monitoring?',
                'answer' => 'Water monitoring is available with eligible plans. Check the plan details on the subscription page for current availability.',
            ],
            [
                'question' => 'When does my subscription become active?',
                'answer' => 'Payments are processed by Stripe. Your subscription is activated after Stripe confirms that payment was successful.',
            ],
            [
                'question' => 'How can I get help or ask about a plan?',
                'answer' => 'Use the contact page to send our team a message, or email info@wateryze.com.',
            ],
            [
                'question' => 'Where can I find more information about billing and terms?',
                'answer' => 'Subscription pricing and plan details are available on the subscription page. Please also review our Terms & Conditions for the terms that apply to using Wateryze.',
            ],
        ];
    }
}
