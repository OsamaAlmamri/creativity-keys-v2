<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base request for admin forms. Access control is handled by the `admin`
 * route middleware. Pages that show a create/edit form in a modal validate
 * into a named error bag so errors and old input stay with that modal.
 */
abstract class AdminFormRequest extends FormRequest
{
    /** Error bag used when creating (POST), or null for the default bag. */
    protected ?string $storeBag = null;

    /** Error bag used when updating (PUT/PATCH), or null for the default bag. */
    protected ?string $updateBag = null;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $bag = $this->isMethod('POST') ? $this->storeBag : $this->updateBag;

        if ($bag !== null) {
            $this->errorBag = $bag;
        }
    }

    protected function isUpdate(): bool
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH');
    }

    /**
     * Absolute http(s) URL or site-relative path; never protocol-relative or javascript: URLs.
     *
     * @return list<string>
     */
    protected static function imageUrlRules(): array
    {
        return ['nullable', 'string', 'max:500', 'regex:#^(https?://|/(?!/))\S+$#'];
    }

    /**
     * @return array<string, string>
     */
    protected static function imageUrlMessages(): array
    {
        return ['image_url.regex' => 'رابط الصورة يجب أن يبدأ بـ https:// أو بمسار داخل الموقع مثل /images/...'];
    }
}
