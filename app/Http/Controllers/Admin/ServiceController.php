<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceFaq;
use App\Models\ServiceFeature;
use App\Models\ServicePricingTier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::with('category')->orderBy('sort_order')->orderBy('id')->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:service_categories,id',
            'title' => 'required|string|max:190',
            'slug' => 'nullable|string|max:190|unique:services,slug',
            'icon' => 'nullable|string|max:50',
            'badge' => 'nullable|string|max:100',
            'hero_subtitle' => 'nullable|string|max:255',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'overview_title' => 'nullable|string|max:255',
            'overview_content' => 'nullable|string',
            'features_title' => 'nullable|string|max:255',
            'process_title' => 'nullable|string|max:255',
            'pricing_title' => 'nullable|string|max:255',
            'pricing_note' => 'nullable|string|max:255',
            'price_starting_at' => 'nullable|string|max:100',
            'features' => 'nullable|string',
            'meta_title' => 'nullable|string|max:190',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_emergency' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'steps' => 'nullable|array',
            'sub_features' => 'nullable|array',
            'pricing_tiers' => 'nullable|array',
            'faqs' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $service = new Service;
            $service->slug = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']).'-'.Str::random(4);
            $service->icon = 'key';
            $service->is_active = $request->boolean('is_active', true);

            $this->fillService($service, $request, $validated);
            $service->save();

            $this->syncChildren($service, $request);
        });

        return redirect()->route('admin.services.index')->with('success', 'تمت إضافة الخدمة بنجاح.');
    }

    public function edit(Service $service): View
    {
        // نضمّن الصنف الحالي حتى لو كان معطلاً حتى لا يُفقد عند الحفظ
        $categories = ServiceCategory::where('is_active', true)
            ->when($service->category_id, fn ($query) => $query->orWhere('id', $service->category_id))
            ->orderBy('sort_order')
            ->get();
        $service->load(['featuresList', 'faqs', 'pricingTiers']);

        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:service_categories,id',
            'title' => 'required|string|max:190',
            'slug' => 'nullable|string|max:190|unique:services,slug,'.$service->id,
            'icon' => 'nullable|string|max:50',
            'badge' => 'nullable|string|max:100',
            'hero_subtitle' => 'nullable|string|max:255',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'overview_title' => 'nullable|string|max:255',
            'overview_content' => 'nullable|string',
            'features_title' => 'nullable|string|max:255',
            'process_title' => 'nullable|string|max:255',
            'pricing_title' => 'nullable|string|max:255',
            'pricing_note' => 'nullable|string|max:255',
            'price_starting_at' => 'nullable|string|max:100',
            'features' => 'nullable|string',
            'meta_title' => 'nullable|string|max:190',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_emergency' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'steps' => 'nullable|array',
            'sub_features' => 'nullable|array',
            'pricing_tiers' => 'nullable|array',
            'faqs' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $validated, $service) {
            if (! empty($validated['slug'])) {
                $service->slug = Str::slug($validated['slug']);
            }
            $service->is_active = $request->boolean('is_active');

            $this->fillService($service, $request, $validated);
            $service->save();

            $this->syncChildren($service, $request);
        });

        return redirect()->route('admin.services.index')->with('success', 'تم تحديث بيانات الخدمة بنجاح.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'تم حذف الخدمة بنجاح.');
    }

    /**
     * الحقول النصية الاختيارية: تُحدَّث فقط إذا وردت في الطلب، ويمكن تفريغها بإرسال قيمة فارغة.
     */
    private const OPTIONAL_FIELDS = [
        'category_id',
        'icon',
        'badge',
        'hero_subtitle',
        'full_description',
        'overview_title',
        'overview_content',
        'features_title',
        'process_title',
        'pricing_title',
        'pricing_note',
        'price_starting_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    /**
     * تعبئة الحقول الأساسية للخدمة من الطلب.
     *
     * @param  array<string, mixed>  $validated
     */
    private function fillService(Service $service, Request $request, array $validated): void
    {
        $service->title = $validated['title'];
        $service->short_description = $validated['short_description'];

        foreach (self::OPTIONAL_FIELDS as $field) {
            if ($request->exists($field)) {
                $service->{$field} = $validated[$field] ?? null;
            }
        }

        if (blank($service->icon)) {
            $service->icon = 'key';
        }

        if ($request->exists('features') || ! $service->exists) {
            $service->features = $this->parseFeatures($validated['features'] ?? null);
        }

        if ($this->shouldSync($request, 'steps')) {
            $steps = $this->parseSteps($request->input('steps', []));
            $service->steps = $steps !== [] ? $steps : null;
        }

        $service->is_emergency = $request->boolean('is_emergency');
        $service->sort_order = (int) ($validated['sort_order'] ?? 0);
    }

    /**
     * مزامنة الجداول الفرعية (البطاقات، الأسعار، الأسئلة الشائعة).
     */
    private function syncChildren(Service $service, Request $request): void
    {
        if ($this->shouldSync($request, 'sub_features')) {
            $service->featuresList()->delete();
            foreach (array_values($request->input('sub_features', [])) as $order => $feature) {
                if (! empty($feature['title'])) {
                    ServiceFeature::create([
                        'service_id' => $service->id,
                        'title' => trim($feature['title']),
                        'description' => trim($feature['description'] ?? ''),
                        'icon' => $feature['icon'] ?? 'sparkles',
                        'badge' => $feature['badge'] ?? null,
                        'sort_order' => $order + 1,
                    ]);
                }
            }
        }

        if ($this->shouldSync($request, 'pricing_tiers')) {
            $service->pricingTiers()->delete();
            foreach (array_values($request->input('pricing_tiers', [])) as $order => $tier) {
                if (! empty($tier['name'])) {
                    ServicePricingTier::create([
                        'service_id' => $service->id,
                        'name' => trim($tier['name']),
                        'price' => trim($tier['price'] ?? ''),
                        'note' => $tier['note'] ?? null,
                        'sort_order' => $order + 1,
                    ]);
                }
            }
        }

        if ($this->shouldSync($request, 'faqs')) {
            $service->faqs()->delete();
            foreach (array_values($request->input('faqs', [])) as $order => $faq) {
                if (! empty($faq['question']) && ! empty($faq['answer'])) {
                    ServiceFaq::create([
                        'service_id' => $service->id,
                        'question' => trim($faq['question']),
                        'answer' => trim($faq['answer']),
                        'sort_order' => $order + 1,
                    ]);
                }
            }
        }
    }

    /**
     * يُزامَن المكرر إذا أُرسلت صفوفه، أو إذا أرسل النموذج علامة المكررات
     * (أي أن المستخدم حذف جميع الصفوف عمداً).
     */
    private function shouldSync(Request $request, string $key): bool
    {
        return is_array($request->input($key)) || $request->boolean('repeaters_submitted');
    }

    /**
     * @return list<string>
     */
    private function parseFeatures(?string $features): array
    {
        if (blank($features)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $features))));
    }

    /**
     * @param  array<int, array<string, mixed>>  $steps
     * @return list<array{step: int, title: string, desc: string}>
     */
    private function parseSteps(array $steps): array
    {
        $parsed = [];

        foreach ($steps as $step) {
            if (! empty($step['title'])) {
                $parsed[] = [
                    'step' => count($parsed) + 1,
                    'title' => trim($step['title']),
                    'desc' => trim($step['desc'] ?? ''),
                ];
            }
        }

        return $parsed;
    }
}
