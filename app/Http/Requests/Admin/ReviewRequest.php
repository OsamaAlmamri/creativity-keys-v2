<?php

namespace App\Http\Requests\Admin;

class ReviewRequest extends AdminFormRequest
{
    protected ?string $updateBag = 'edit';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'client_name' => 'required|string|max:100',
            'client_title' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'service_rendered' => 'nullable|string|max:150',
            'comment' => 'required|string|max:1000',
            'is_approved' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rating.min' => 'التقييم يجب أن يكون بين نجمة و 5 نجوم',
            'rating.max' => 'التقييم يجب أن يكون بين نجمة و 5 نجوم',
        ];
    }
}
