<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\SlugRedirect;
use App\Support\SiteInfo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ServiceCategory::where('is_active', true)
            ->whereHas('services', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);

        $activeCategory = $request->filled('category')
            ? $categories->firstWhere('slug', $request->input('category'))
            : null;

        $services = Service::where('is_active', true)
            ->when($activeCategory, fn ($query) => $query->where('category_id', $activeCategory->id))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('services.index', compact('services', 'categories', 'activeCategory'));
    }

    public function show(string $slug): View|RedirectResponse
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'featuresList', 'faqs', 'pricingTiers'])
            ->first();

        if (! $service) {
            $renamed = Service::where('is_active', true)->find(SlugRedirect::targetId('service', $slug));
            abort_unless($renamed, 404);

            return redirect()->route('services.show', $renamed->slug, 301);
        }

        $relatedServices = Service::where('is_active', true)
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        $settings = Setting::allCached();
        $site = app(SiteInfo::class);
        $cityName = $site->city();

        // Structured Schema: Service
        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->meta_description ?? $service->short_description,
            'provider' => [
                '@type' => 'Locksmith',
                'name' => $site->name(),
                'telephone' => $site->phoneE164(),
                'url' => route('home'),
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => $cityName,
            ],
        ];

        // Only advertise a price the admin actually entered.
        if (($price = $service->startingPriceAmount()) !== null) {
            $serviceSchema['offers'] = [
                '@type' => 'Offer',
                'price' => $price,
                'priceCurrency' => 'SAR',
            ];
        }

        // Structured Schema: FAQPage (if faqs exist)
        $faqSchema = null;
        if ($service->faqs->isNotEmpty()) {
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $service->faqs->map(function ($faq) {
                    return [
                        '@type' => 'Question',
                        'name' => $faq->question,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $faq->answer,
                        ],
                    ];
                })->toArray(),
            ];
        }

        return view('services.show', compact(
            'service',
            'relatedServices',
            'settings',
            'cityName',
            'serviceSchema',
            'faqSchema'
        ));
    }
}
