<?php

namespace Tests\Feature;

use App\Mail\NewsletterSubscriptionConfirmation;
use App\Models\Admin;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class NewsletterSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_form_saves_a_normalized_email_and_shows_success_message(): void
    {
        Mail::fake();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('action="'.route('newsletter.subscribe').'"', false)
            ->assertSee('name="email"', false)
            ->assertSee('type="email"', false)
            ->assertSee('data-newsletter-form', false)
            ->assertSee('data-newsletter-feedback', false)
            ->assertSee('newsletter-subscription.js', false);

        $this->from(route('home'))
            ->post(route('newsletter.subscribe'), ['email' => '  PERSON@EXAMPLE.COM  '])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success', 'Thank you for subscribing');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'person@example.com',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-flash-success', false)
            ->assertSee('Thank you for subscribing', false);

        Mail::assertSent(NewsletterSubscriptionConfirmation::class, function (NewsletterSubscriptionConfirmation $mail): bool {
            return $mail->hasTo('person@example.com')
                && str_contains($mail->render(), 'You are now subscribed')
                && str_contains($mail->render(), 'person@example.com');
        });
    }

    public function test_invalid_and_duplicate_emails_are_rejected(): void
    {
        Mail::fake();

        $this->from(route('home'))
            ->post(route('newsletter.subscribe'), ['email' => 'not-an-email'])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('email');

        NewsletterSubscriber::query()->create([
            'email' => 'person@example.com',
            'subscribed_at' => now(),
        ]);

        $this->from(route('home'))
            ->post(route('newsletter.subscribe'), ['email' => 'PERSON@example.com'])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('email', 'This email is already subscribed.');

        $this->assertDatabaseCount('newsletter_subscribers', 1);
        Mail::assertNothingOutgoing();
    }

    public function test_ajax_subscription_returns_json_and_validation_errors_without_redirecting(): void
    {
        Mail::fake();

        $this->postJson(route('newsletter.subscribe'), ['email' => 'invalid-address'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->postJson(route('newsletter.subscribe'), ['email' => 'reader@example.com'])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message', 'Thank you for subscribing');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
        ]);
        Mail::assertSent(NewsletterSubscriptionConfirmation::class, fn (NewsletterSubscriptionConfirmation $mail): bool => $mail->hasTo('reader@example.com'));
    }

    public function test_subscription_is_saved_and_warning_shown_if_confirmation_email_fails(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('reader@example.com')
            ->andReturn(new class
            {
                public function send(NewsletterSubscriptionConfirmation $mail): void
                {
                    throw new TransportException('Mail server unavailable');
                }
            });

        $this->from(route('home'))
            ->post(route('newsletter.subscribe'), ['email' => 'reader@example.com'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('warning', 'Your email was saved, but we could not send a confirmation email. Please contact info@wateryze.com if you need help.');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
        ]);
    }

    public function test_admin_can_view_newsletter_subscribers(): void
    {
        $admin = Admin::factory()->create();
        NewsletterSubscriber::query()->create([
            'email' => 'reader@example.com',
            'subscribed_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.newsletter-subscribers.index'))
            ->assertOk()
            ->assertSee('Newsletter Subscribers')
            ->assertSee('reader@example.com');
    }
}
