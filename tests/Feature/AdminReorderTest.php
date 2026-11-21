<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReorderTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_reordering_reuses_the_existing_positions(): void
    {
        $a = Service::factory()->create(['sort_order' => 10]);
        $b = Service::factory()->create(['sort_order' => 20]);
        $c = Service::factory()->create(['sort_order' => 30]);

        $this->actingAs($this->admin)
            ->postJson(route('admin.reorder', 'services'), ['ids' => [$c->id, $a->id, $b->id]])
            ->assertOk()
            ->assertJson(['message' => 'تم حفظ الترتيب الجديد.']);

        $this->assertSame([10, 20, 30], [$c->fresh()->sort_order, $a->fresh()->sort_order, $b->fresh()->sort_order]);
    }

    public function test_duplicate_positions_become_sequential(): void
    {
        $items = GalleryItem::factory()->count(3)->create(['sort_order' => 0]);
        $ids = $items->pluck('id')->reverse()->values()->all();

        $this->actingAs($this->admin)->postJson(route('admin.reorder', 'gallery'), ['ids' => $ids])->assertOk();

        $this->assertSame($ids, GalleryItem::orderBy('sort_order')->pluck('id')->all());
    }

    public function test_invalid_reorder_requests_are_rejected(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/reorder/users', ['ids' => [1]])->assertNotFound();
        $this->actingAs($this->admin)->postJson(route('admin.reorder', 'services'), ['ids' => [1, 1]])->assertUnprocessable();
    }

    public function test_guests_cannot_reorder(): void
    {
        $this->postJson(route('admin.reorder', 'services'), ['ids' => [1]])->assertUnauthorized();
    }
}
