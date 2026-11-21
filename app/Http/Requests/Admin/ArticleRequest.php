<?php

namespace App\Http\Requests\Admin;

use App\Support\ArticleContent;
use Illuminate\Validation\Rule;

class ArticleRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:220',
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('articles', 'slug')->ignore($this->route('article'))],
            'category' => 'required|string|max:100',
            'excerpt' => 'required|string|max:1000',
            'content' => ['required', 'string', 'max:200000', function (string $attribute, mixed $value, \Closure $fail) {
                if (ArticleContent::plainText($value) === '') {
                    $fail('نص ومحتوى المقال مطلوب');
                }
            }],
            'image_file' => 'nullable|image|max:5120',
            'image_url' => self::imageUrlRules(),
            'read_time' => 'nullable|string|max:50',
            'meta_title' => 'nullable|string|max:190',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المقال مطلوب',
            'excerpt.required' => 'المقدمة المختصرة للمقال مطلوبة',
            'content.required' => 'نص ومحتوى المقال مطلوب',
        ] + self::imageUrlMessages();
    }
}
