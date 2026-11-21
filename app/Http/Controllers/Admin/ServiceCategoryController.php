<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceCategoryRequest;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ServiceCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ServiceCategory::withCount('services')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.services.categories', compact('categories'));
    }

    public function store(ServiceCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ServiceCategory::create([
            'name' => $validated['name'],
            'slug' => ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']).'-'.Str::random(4),
            'icon' => $validated['icon'] ?? 'key',
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.service-categories.index')->with('success', 'تمت إضافة صنف الخدمة بنجاح.');
    }

    public function update(ServiceCategoryRequest $request, ServiceCategory $serviceCategory): RedirectResponse
    {
        $validated = $request->validated();

        $serviceCategory->name = $validated['name'];
        if (! empty($validated['slug'])) {
            $serviceCategory->slug = Str::slug($validated['slug']);
        }
        $serviceCategory->icon = $validated['icon'] ?? $serviceCategory->icon;
        $serviceCategory->description = $validated['description'] ?? null;
        $serviceCategory->sort_order = (int) ($validated['sort_order'] ?? 0);
        $serviceCategory->is_active = $request->boolean('is_active');
        $serviceCategory->save();

        return redirect()->route('admin.service-categories.index')->with('success', 'تم تحديث صنف الخدمة بنجاح.');
    }

    public function destroy(ServiceCategory $serviceCategory): RedirectResponse
    {
        Gate::authorize('delete', $serviceCategory);

        $serviceCategory->delete();

        return redirect()->route('admin.service-categories.index')->with('success', 'تم حذف صنف الخدمة بنجاح.');
    }
}
