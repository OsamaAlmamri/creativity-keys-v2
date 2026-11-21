<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class ServiceCategoryRequest extends AdminFormRequest
{
    protected ?string $updateBag = 'edit';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('service_categories', 'slug')->ignore($this->route('service_category'))],
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'اسم صنف الخدمة'];
    }
}
