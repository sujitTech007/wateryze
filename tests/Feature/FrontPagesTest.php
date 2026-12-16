<?php

namespace Tests\Feature;

use App\Mail\ContactUsConfirmation;
use App\Models\Admin;
use App\Models\ContactMessage;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class FrontPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_with_the_shared_navigation_and_footer(): void
    {
        $routes = [
            'home',
            'about',
            'service',
            'industry',
            'subscription',
            'contact',
            'terms',
            'privacy',
            'faq',
            'login',
            'signup',
        ];

        foreach ($routes as $route) {
            $response = $this->get(route($route));

            $response->assertOk()
                ->assertSee(route('home'), false)
                ->assertSee(route('contact'), false)
                ->assertSee('Wateryze Platform');
        }
    }

    public function test_privacy_policy_is_linked_from_the_footer_and_signup_form(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Privacy & Cookies Policy')
            ->assertSee('Cookies and Similar Technologies')
            ->assertSee('info@wateryze.com');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('privacy').'"', false)
            ->assertSee('Privacy & Cookies Policy', false);

        $this->get(route('signup'))
            ->assertOk()
            ->assertSee('href="'.route('privacy').'"', false)
            ->assertSee('Privacy Policy');
    }

    public function test_faq_page_and_homepage_preview_are_linked_from_the_footer(): void
    {
        $this->get(route('faq'))
            ->assertOk()
            ->assertSee('Frequently Asked Questions')
            ->assertSee('What is Wateryze?')
            ->assertSee('When does my subscription become active?');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('What is Wateryze?')
            ->assertSee('href="'.route('faq').'"', false)
            ->assertSee('View all FAQs');
    }

    public function test_home_page_displays_active_database_plans_and_purchase_actions(): void
    {
        $plan = SubscriptionPlan::query()->where('name', 'Premium')->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Choose Your')
            ->assertSee('Plan')
            ->assertSee($plan->name)
            ->assertSee('CAD '.number_format((float) $plan->amount, 2))
            ->assertSee(route('signup', ['plan_id' => $plan->id]), false)
            ->assertSee('Premium water monitoring access');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('user.subscription.checkout', $plan), false)
            ->assertSee('Purchase '.$plan->name);
    }

    public function test_contact_form_sends_a_confirmation_email_with_the_submitted_details(): void
    {
        Mail::fake();

        $contact = [
            'username' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'business_type' => 'brewery',
            'country_code' => '+44',
            'phone_country' => 'gb',
            'phone' => '5551234567',
            'message' => 'I would like to learn more about your services.',
        ];

        $this->get(route('contact'))->assertOk();
        $contact['captcha_answer'] = session('contact_captcha.answer');

        $this->post(route('contact.submit'), $contact)
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success', 'Thank you for contacting Wateryze. We have sent a confirmation email to taylor@example.com.');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'business_type' => 'Breweries',
            'country_code' => '+44',
            'phone' => '5551234567',
            'message' => $contact['message'],
        ]);
        $this->assertNotNull(ContactMessage::query()->firstOrFail()->confirmation_sent_at);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('sweetalert2', false)
            ->assertSee('data-flash-success', false);

        Mail::assertSent(ContactUsConfirmation::class, function (ContactUsConfirmation $mail) use ($contact): bool {
            $rendered = $mail->render();

            return $mail->hasTo($contact['email'])
                && str_contains($rendered, $contact['username'])
                && str_contains($rendered, 'Breweries')
                && str_contains($rendered, '+44 5551234567')
                && str_contains($rendered, $contact['phone'])
                && str_contains($rendered, $contact['message']);
        });
    }

    public function test_contact_form_shows_target_industry_options_and_phone_constraints(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('value="spa"', false)
            ->assertSee('value="winery"', false)
            ->assertSee('value="brewery"', false)
            ->assertSee('value="fmcg_manufacturer"', false)
            ->assertSee('Spas')
            ->assertSee('Wineries')
            ->assertSee('Breweries')
            ->assertSee('FMCG manufacturers')
            ->assertSee('pattern="[0-9]{4,15}"', false)
            ->assertSee('data-contact-phone', false)
            ->assertSee('name="country_code"', false)
            ->assertSee('name="phone_country"', false)
            ->assertSee('intlTelInput.min.js', false)
            ->assertSee('contact-form.js', false)
            ->assertSee('Security check: what is', false)
            ->assertSee('name="captcha_answer"', false)
            ->assertSee('type="tel" name="phone"', false)
            ->assertSee('maxlength="15"', false)
            ->assertSee('maxlength="254"', false)
            ->assertSee('maxlength="2000"', false);
    }

    public function test_contact_form_validates_required_fields_before_sending_email(): void
    {
        Mail::fake();

        $this->get(route('contact'))->assertOk();
        $this->from(route('contact'))
            ->post(route('contact.submit'), [
                'username' => 'Taylor Example',
                'email' => 'not-an-email',
                'business_type' => 'unknown-industry',
                'country_code' => 'invalid',
                'phone' => '5551234567',
                'message' => '',
                'captcha_answer' => session('contact_captcha.answer'),
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['email', 'business_type', 'country_code', 'message']);

        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_rejects_invalid_phone_numbers(): void
    {
        Mail::fake();

        foreach (['123', '55512A4567', '+1555123456', '1234567890123456'] as $phone) {
            $this->get(route('contact'))->assertOk();
            $this->from(route('contact'))
                ->post(route('contact.submit'), [
                    'username' => 'Taylor Example',
                    'email' => 'taylor@example.com',
                    'business_type' => 'brewery',
                    'country_code' => '+1',
                    'phone' => $phone,
                    'message' => 'I would like to learn more about your services.',
                    'captcha_answer' => session('contact_captcha.answer'),
                ])
                ->assertRedirect(route('contact'))
                ->assertSessionHasErrors('phone');
        }

        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_rejects_an_incorrect_captcha_answer(): void
    {
        Mail::fake();
        $this->get(route('contact'))->assertOk();
        $correctAnswer = (int) session('contact_captcha.answer');

        $this->from(route('contact'))
            ->post(route('contact.submit'), [
                'username' => 'Taylor Example',
                'email' => 'taylor@example.com',
                'business_type' => 'brewery',
                'country_code' => '+1',
                'phone' => '5551234567',
                'message' => 'I would like to learn more about your services.',
                'captcha_answer' => $correctAnswer === 2 ? 3 : 2,
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors('captcha_answer');

        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_admin_can_review_saved_contact_messages(): void
    {
        $admin = Admin::factory()->create();
        ContactMessage::query()->create([
            'name' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'business_type' => 'Breweries',
            'phone' => '5551234567',
            'country_code' => '+44',
            'message' => 'Please contact me about wastewater compliance.',
            'confirmation_sent_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee('Contact Messages')
            ->assertSee('taylor@example.com')
            ->assertSee('Breweries')
            ->assertSee('+44 5551234567')
            ->assertSee('tel:+445551234567', false)
            ->assertSee('Please contact me about wastewater compliance.');

        $this->get(route('admin.contact-messages.index', ['search' => '+44']))
            ->assertOk()
            ->assertSee('+44 5551234567');
    }

    public function test_contact_message_is_saved_even_when_confirmation_email_fails(): void
    {
        $this->get(route('contact'))->assertOk();
        Mail::shouldReceive('to')
            ->once()
            ->with('taylor@example.com')
            ->andReturn(new class
            {
                public function send(ContactUsConfirmation $mail): void
                {
                    throw new TransportException('Mail server unavailable');
                }
            });

        $this->post(route('contact.submit'), [
            'username' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'business_type' => 'brewery',
            'country_code' => '+1',
            'phone' => '5551234567',
            'message' => 'Please contact me about wastewater compliance.',
            'captcha_answer' => session('contact_captcha.answer'),
        ])->assertRedirect(route('contact'))
            ->assertSessionHas('warning');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'taylor@example.com',
            'message' => 'Please contact me about wastewater compliance.',
            'confirmation_sent_at' => null,
        ]);
    }
}
