<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class ServiceRequest extends AdminFormRequest
{
    public const FEATURE_ICONS = ['cpu-chip', 'sparkles', 'shield-check', 'lock-open', 'battery', 'wrench', 'clock', 'key'];

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'nullable|exists:service_categories,id',
            'title' => 'required|string|max:190',
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('services', 'slug')->ignore($this->route('service'))],
            'icon' => 'nullable|string|max:50',
            'badge' => 'nullable|string|max:100',
            'hero_subtitle' => 'nullable|string|max:255',
            'short_description' => 'required|string|max:1000',
            'full_description' => 'nullable|string',
            'overview_title' => 'nullable|string|max:255',
            'overview_content' => 'nullable|string',
            'features_title' => 'nullable|string|max:255',
            'process_title' => 'nullable|string|max:255',
            'pricing_title' => 'nullable|string|max:255',
            'pricing_note' => 'nullable|string|max:255',
            'price_starting_at' => 'nullable|string|max:100',
            'features' => 'nullable|string|max:3000',
            'meta_title' => 'nullable|string|max:190',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:1000',
            'is_emergency' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:65535',

            'steps' => 'nullable|array|max:30',
            'steps.*.title' => 'nullable|string|max:190',
            'steps.*.desc' => 'nullable|string|max:1000',

            'sub_features' => 'nullable|array|max:30',
            'sub_features.*.title' => 'nullable|string|max:190',
            'sub_features.*.badge' => 'nullable|string|max:100',
            'sub_features.*.icon' => ['nullable', Rule::in(self::FEATURE_ICONS)],
            'sub_features.*.description' => 'nullable|string|max:1000',

            'pricing_tiers' => 'nullable|array|max:30',
            'pricing_tiers.*.name' => 'nullable|string|max:190',
            'pricing_tiers.*.price' => 'nullable|string|max:100',
            'pricing_tiers.*.note' => 'nullable|string|max:255',

            'faqs' => 'nullable|array|max:30',
            'faqs.*.question' => 'nullable|string|max:255',
            'faqs.*.answer' => 'nullable|string|max:2000',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'steps.*.title' => 'عنوان الخطوة',
            'steps.*.desc' => 'شرح الخطوة',
            'sub_features.*.title' => 'عنوان البطاقة',
            'sub_features.*.badge' => 'وسم البطاقة',
            'sub_features.*.icon' => 'أيقونة البطاقة',
            'sub_features.*.description' => 'وصف البطاقة',
            'pricing_tiers.*.name' => 'اسم صف السعر',
            'pricing_tiers.*.price' => 'السعر',
            'pricing_tiers.*.note' => 'ملاحظة السعر',
            'faqs.*.question' => 'السؤال',
            'faqs.*.answer' => 'الإجابة',
        ];
    }
}
