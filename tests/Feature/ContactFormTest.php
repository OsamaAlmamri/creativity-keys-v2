<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_contact_form(): void
    {
        $payload = [
            'name' => 'خالد السالم',
            'phone' => '0551112233',
            'service_needed' => 'فتح باب شقة',
            'city_district' => 'حي الملز',
            'is_emergency' => '1',
            'message' => 'أنا محتجز خارج الشقة والمفتاح بالداخل.',
        ];

        $response = $this->post(route('contact.store'), $payload);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'خالد السالم',
            'phone' => '0551112233',
            'is_emergency' => true,
        ]);
    }

    public function test_contact_form_requires_name_phone_and_message(): void
    {
        $response = $this->post(route('contact.store'), []);

        $response->assertSessionHasErrors(['name', 'phone', 'message']);
    }

    public function test_validation_errors_return_the_visitor_to_the_form(): void
    {
        $response = $this->from(route('home'))->post(route('contact.store'), []);

        $response->assertRedirect(route('home').'#contact');
    }

    public function test_phone_numbers_are_normalised_and_validated(): void
    {
        $base = ['name' => 'سعد', 'message' => 'أحتاج نسخ مفتاح'];

        $this->post(route('contact.store'), $base + ['phone' => '055 123 4567'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('contact_messages', ['phone' => '0551234567']);

        $this->post(route('contact.store'), $base + ['phone' => '٠٥٥١٢٣٤٥٦٧'])->assertSessionHasNoErrors();
        $this->post(route('contact.store'), $base + ['phone' => '+44 20 7946 0958'])->assertSessionHasNoErrors();

        $this->post(route('contact.store'), $base + ['phone' => '12345'])->assertSessionHasErrors('phone');
        $this->post(route('contact.store'), $base + ['phone' => 'abc'])->assertSessionHasErrors('phone');
    }

    public function test_field_errors_are_shown_next_to_each_field(): void
    {
        $this->followingRedirects()
            ->from(route('home'))
            ->post(route('contact.store'), ['phone' => '123'])
            ->assertSee('id="name-error"', false)
            ->assertSee('aria-describedby="phone-error"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('data-form-errors', false);
    }

    public function test_service_query_preselects_the_service_in_the_form(): void
    {
        $service = Service::factory()->create(['title' => 'فتح خزنة', 'slug' => 'safe-opening', 'is_active' => true]);

        $this->get(route('home', ['service' => $service->slug]))
            ->assertSee('<option value="فتح خزنة" selected', false);

        $this->get(route('services.show', $service->slug))
            ->assertSee(route('home', ['service' => $service->slug]).'#contact', false);
    }
}
