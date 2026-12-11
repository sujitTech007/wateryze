<?php

namespace Tests\Feature;

use App\Mail\ServiceRequestConfirmation;
use App\Models\Admin;
use App\Models\ServiceRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_page_request_is_saved_and_confirmation_email_is_sent(): void
    {
        Mail::fake();

        $requestData = [
            'name' => 'Taylor Example',
            'business_name' => 'Example Foods',
            'email' => '  TAYLOR@example.com ',
            'phone' => '+1 555 123 4567',
            'service_interest' => 'wastewater_treatment',
            'request_type' => 'quote',
            'location' => 'Vancouver, British Columbia',
            'message' => 'We need help improving our wastewater treatment process.',
            'consent' => '1',
        ];

        $this->get(route('service'))
            ->assertOk()
            ->assertSee('action="'.route('service-request.submit').'"', false)
            ->assertSee('name="service_interest"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="consent"', false);

        $this->post(route('service-request.submit'), $requestData)
            ->assertRedirect(route('service'))
            ->assertSessionHas('success', 'Thank you, Taylor Example. Your service request was received, and a confirmation email has been sent to taylor@example.com.');

        $this->get(route('service'))
            ->assertOk()
            ->assertSee('data-flash-success', false)
            ->assertSee('Your service request was received', false);

        $serviceRequest = ServiceRequest::query()->where('email', 'taylor@example.com')->firstOrFail();
        $this->assertSame('Example Foods', $serviceRequest->business_name);
        $this->assertSame('wastewater_treatment', $serviceRequest->service_interest);
        $this->assertNotNull($serviceRequest->consented_at);
        $this->assertNotNull($serviceRequest->confirmation_sent_at);

        Mail::assertSent(ServiceRequestConfirmation::class, function (ServiceRequestConfirmation $mail): bool {
            $rendered = $mail->render();

            return $mail->hasTo('taylor@example.com')
                && str_contains($rendered, 'Example Foods')
                && str_contains($rendered, 'Vancouver, British Columbia')
                && str_contains($rendered, 'improving our wastewater treatment process');
        });
    }

    public function test_service_request_rejects_invalid_fields_and_missing_consent(): void
    {
        Mail::fake();

        $this->from(route('service'))
            ->post(route('service-request.submit'), [
                'name' => 'Taylor Example',
                'business_name' => 'Example Foods',
                'email' => 'not-an-email',
                'phone' => '+1 555 123 4567',
                'service_interest' => 'not-a-service',
                'request_type' => 'quote',
                'location' => 'Vancouver, British Columbia',
                'message' => 'Please contact me.',
            ])
            ->assertRedirect(route('service'))
            ->assertSessionHasErrors(['email', 'service_interest', 'consent']);

        $this->assertDatabaseCount('service_requests', 0);
        Mail::assertNothingOutgoing();
    }

    public function test_admin_can_view_service_requests(): void
    {
        $admin = Admin::factory()->create();
        $serviceRequest = ServiceRequest::query()->create([
            'name' => 'Taylor Example',
            'business_name' => 'Example Foods',
            'email' => 'taylor@example.com',
            'phone' => '+1 555 123 4567',
            'service_interest' => 'wastewater_treatment',
            'request_type' => 'quote',
            'location' => 'Vancouver, British Columbia',
            'message' => 'Please contact me about a quote.',
            'consented_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.service-requests.index'))
            ->assertOk()
            ->assertSee('Service Requests')
            ->assertSee($serviceRequest->email)
            ->assertSee($serviceRequest->business_name)
            ->assertSee($serviceRequest->message);
    }
}
