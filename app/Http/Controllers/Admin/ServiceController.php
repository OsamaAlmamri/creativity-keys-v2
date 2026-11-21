<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceFaq;
use App\Models\ServiceFeature;
use App\Models\ServicePricingTier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::with('category')
            ->search($request->query('q'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->query('status') === 'active', fn ($query) => $query->where('is_active', true))
            ->when($request->query('status') === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $categories = ServiceCategory::orderBy('sort_order')->pluck('name', 'id');

        return view('admin.services.index', compact('services', 'categories'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.services.create', compact('categories'));
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $validated = $request->validated();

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

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $validated = $request->validated();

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

    /**
     * نسخ خدمة مع بطاقاتها وأسعارها وأسئلتها كمسودة معطلة لتعديلها.
     */
    public function duplicate(Service $service): RedirectResponse
    {
        $copy = DB::transaction(function () use ($service) {
            $service->load(['featuresList', 'pricingTiers', 'faqs']);

            $copy = $service->replicate(['slug']);
            $copy->title = $service->title.' (نسخة)';
            $copy->slug = Str::limit($service->slug, 170, '').'-copy-'.Str::lower(Str::random(5));
            $copy->is_active = false;
            $copy->save();

            foreach (['featuresList', 'pricingTiers', 'faqs'] as $relation) {
                foreach ($service->{$relation} as $child) {
                    $copy->{$relation}()->save($child->replicate(['service_id']));
                }
            }

            return $copy;
        });

        return redirect()->route('admin.services.edit', $copy)
            ->with('success', 'تم نسخ الخدمة كمسودة معطلة. عدّل البيانات ثم فعّلها عند الجاهزية.');
    }

    public function toggle(Service $service): JsonResponse|RedirectResponse
    {
        $service->is_active = ! $service->is_active;
        $service->save();

        return $this->toggleResponse(
            $service->is_active,
            $service->is_active ? 'تم تفعيل الخدمة وإظهارها في الموقع.' : 'تم إيقاف الخدمة وإخفاؤها من الموقع.'
        );
    }

    public function destroy(Service $service): RedirectResponse
    {
        Gate::authorize('delete', $service);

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
