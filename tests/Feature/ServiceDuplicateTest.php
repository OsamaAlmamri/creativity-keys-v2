<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceFaq;
use App\Models\ServiceFeature;
use App\Models\ServicePricingTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDuplicateTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicating_a_service_copies_children_as_an_inactive_draft(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $service = Service::factory()->create(['title' => 'برمجة مفاتيح', 'slug' => 'car-keys', 'is_active' => true]);
        ServiceFeature::create(['service_id' => $service->id, 'title' => 'ميزة', 'description' => 'وصف', 'icon' => 'key', 'sort_order' => 1]);
        ServicePricingTier::create(['service_id' => $service->id, 'name' => 'سعر', 'price' => '100', 'sort_order' => 1]);
        ServiceFaq::create(['service_id' => $service->id, 'question' => 'سؤال؟', 'answer' => 'جواب', 'sort_order' => 1]);

        $response = $this->actingAs($admin)->post(route('admin.services.duplicate', $service));

        $copy = Service::where('id', '!=', $service->id)->firstOrFail();
        $response->assertRedirect(route('admin.services.edit', $copy));

        $this->assertSame('برمجة مفاتيح (نسخة)', $copy->title);
        $this->assertStringStartsWith('car-keys-copy-', $copy->slug);
        $this->assertFalse($copy->is_active);
        $this->assertCount(1, $copy->featuresList);
        $this->assertCount(1, $copy->pricingTiers);
        $this->assertCount(1, $copy->faqs);
        // The original keeps its own rows.
        $this->assertCount(1, $service->fresh()->faqs);
    }
}
