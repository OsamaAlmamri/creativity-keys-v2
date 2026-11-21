<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryItemRequest;
use App\Models\GalleryItem;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(Request $request): View
    {
        $items = GalleryItem::query()
            ->search($request->query('q'))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->query('category')))
            ->when($request->query('status') === 'active', fn ($query) => $query->where('is_active', true))
            ->when($request->query('status') === 'hidden', fn ($query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        $categories = GalleryItem::select('category')->distinct()->pluck('category');

        return view('admin.gallery.index', compact('items', 'categories'));
    }

    public function store(GalleryItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imageUrl = $validated['image_url'] ?? null;

        if ($request->hasFile('image_file')) {
            $imageUrl = $this->images->store($request->file('image_file'), 'gallery');
        }

        GalleryItem::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'image_url' => $imageUrl,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'تمت إضافة العمل إلى معرض الصور بنجاح.');
    }

    public function update(GalleryItemRequest $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image_file')) {
            $gallery->image_url = $this->images->replace($gallery->image_url, $request->file('image_file'), 'gallery');
        } elseif (! empty($validated['image_url']) && $validated['image_url'] !== $gallery->image_url) {
            $this->images->delete($gallery->image_url);
            $gallery->image_url = $validated['image_url'];
        }

        $gallery->title = $validated['title'];
        $gallery->category = $validated['category'];
        $gallery->description = $validated['description'] ?? null;
        $gallery->sort_order = (int) ($validated['sort_order'] ?? 0);
        $gallery->is_active = $request->boolean('is_active');
        $gallery->save();

        return redirect()->route('admin.gallery.index')->with('success', 'تم تحديث عنصر معرض الأعمال بنجاح.');
    }

    public function toggle(GalleryItem $gallery): JsonResponse|RedirectResponse
    {
        $gallery->is_active = ! $gallery->is_active;
        $gallery->save();

        return $this->toggleResponse(
            $gallery->is_active,
            $gallery->is_active ? 'تم إظهار الصورة في معرض الأعمال.' : 'تم إخفاء الصورة من معرض الأعمال.'
        );
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        Gate::authorize('delete', $gallery);

        $gallery->delete();
        $this->images->delete($gallery->image_url);

        return redirect()->route('admin.gallery.index')->with('success', 'تم حذف الصورة من المعرض.');
    }
}
