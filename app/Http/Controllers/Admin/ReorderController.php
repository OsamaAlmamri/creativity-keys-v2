<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * حفظ الترتيب الجديد بعد السحب والإفلات في قوائم لوحة التحكم.
 */
class ReorderController extends Controller
{
    /**
     * @var array<string, class-string<Model>>
     */
    public const RESOURCES = [
        'services' => Service::class,
        'categories' => ServiceCategory::class,
        'gallery' => GalleryItem::class,
        'reviews' => Review::class,
    ];

    public function __invoke(Request $request, string $resource): JsonResponse
    {
        abort_unless(array_key_exists($resource, self::RESOURCES), 404);

        $ids = $request->validate([
            'ids' => ['required', 'array', 'max:500'],
            'ids.*' => ['integer', 'distinct'],
        ])['ids'];

        $modelClass = self::RESOURCES[$resource];
        $current = $modelClass::query()->whereKey($ids)->pluck('sort_order', 'id');

        // Reuse the positions these items already occupied so items on other
        // pages (or hidden by a filter) keep their place relative to them.
        $slots = $current->values()->map(fn ($order) => (int) $order)->sort()->values();
        if ($slots->unique()->count() !== $slots->count()) {
            $start = (int) $slots->first();
            $slots = collect(range($start, $start + $slots->count() - 1));
        }

        $orderedIds = array_values(array_filter($ids, fn ($id) => $current->has($id)));

        DB::transaction(function () use ($modelClass, $orderedIds, $slots, $current) {
            foreach ($orderedIds as $index => $id) {
                if ((int) $current[$id] !== $slots[$index]) {
                    $modelClass::query()->whereKey($id)->update(['sort_order' => $slots[$index]]);
                }
            }
        });

        return response()->json(['message' => 'تم حفظ الترتيب الجديد.']);
    }
}
