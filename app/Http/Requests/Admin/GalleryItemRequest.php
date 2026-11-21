<?php

namespace App\Http\Requests\Admin;

class GalleryItemRequest extends AdminFormRequest
{
    protected ?string $updateBag = 'edit';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:190',
            'category' => 'required|string|max:100',
            'image_file' => [$this->isUpdate() ? 'nullable' : 'required_without:image_url', 'nullable', 'image', 'max:5120'],
            'image_url' => self::imageUrlRules(),
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'يرجى إدخال عنوان الصورة',
            'category.required' => 'يرجى تحديد التصنيف',
            'image_file.required_without' => 'يرجى إما رفع ملف صورة أو تزويد رابط صورة مباشر.',
        ] + self::imageUrlMessages();
    }
}
