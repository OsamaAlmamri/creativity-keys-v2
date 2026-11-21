<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): View
    {
        $items = GalleryItem::orderBy('sort_order')->orderBy('id', 'desc')->paginate(12);
        $categories = GalleryItem::select('category')->distinct()->pluck('category');

        return view('admin.gallery.index', compact('items', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:190',
            'category' => 'required|string|max:100',
            'image_file' => 'nullable|image|max:5120',
            'image_url' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/(?!/))\S+$#'],
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
        ], [
            'title.required' => 'يرجى إدخال عنوان الصورة',
            'category.required' => 'يرجى تحديد التصنيف',
            'image_url.regex' => 'رابط الصورة يجب أن يبدأ بـ https:// أو بمسار داخل الموقع مثل /images/...',
        ]);

        $imageUrl = $validated['image_url'] ?? null;

        if ($request->hasFile('image_file')) {
            $imageUrl = $this->images->store($request->file('image_file'), 'gallery');
        }

        if (empty($imageUrl)) {
            return back()->withErrors(['image_url' => 'يرجى إما رفع ملف صورة أو تزويد رابط صورة مباشر.'])->withInput();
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

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validateWithBag('edit', [
            'title' => 'required|string|max:190',
            'category' => 'required|string|max:100',
            'image_file' => 'nullable|image|max:5120',
            'image_url' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/(?!/))\S+$#'],
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'title.required' => 'يرجى إدخال عنوان الصورة',
            'category.required' => 'يرجى تحديد التصنيف',
            'image_url.regex' => 'رابط الصورة يجب أن يبدأ بـ https:// أو بمسار داخل الموقع مثل /images/...',
        ]);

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

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();
        $this->images->delete($gallery->image_url);

        return redirect()->route('admin.gallery.index')->with('success', 'تم حذف الصورة من المعرض.');
    }
}
