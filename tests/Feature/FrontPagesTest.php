<?php

namespace Tests\Feature;

use App\Mail\ContactUsConfirmation;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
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
            'business_type' => 'Food processing',
            'phone' => '+1 555 123 4567',
            'message' => 'I would like to learn more about your services.',
        ];

        $this->post(route('contact.submit'), $contact)
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success', 'Thank you for contacting Wateryze. We have sent a confirmation email to taylor@example.com.');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('sweetalert2', false)
            ->assertSee('data-flash-success', false);

        Mail::assertSent(ContactUsConfirmation::class, function (ContactUsConfirmation $mail) use ($contact): bool {
            $rendered = $mail->render();

            return $mail->hasTo($contact['email'])
                && str_contains($rendered, $contact['username'])
                && str_contains($rendered, $contact['business_type'])
                && str_contains($rendered, $contact['phone'])
                && str_contains($rendered, $contact['message']);
        });
    }

    public function test_contact_form_validates_required_fields_before_sending_email(): void
    {
        Mail::fake();

        $this->from(route('contact'))
            ->post(route('contact.submit'), [
                'username' => 'Taylor Example',
                'email' => 'not-an-email',
                'business_type' => 'Food processing',
                'phone' => '+1 555 123 4567',
                'message' => '',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['email', 'message']);

        Mail::assertNothingOutgoing();
    }
}
