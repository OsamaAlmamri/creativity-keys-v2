<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UserRequest extends AdminFormRequest
{
    protected ?string $storeBag = 'create';

    protected ?string $updateBag = 'edit';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'password' => [$this->isUpdate() ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'manager'])],
            'phone' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المستخدم مطلوب',
            'email.unique' => 'هذا البريد الإلكتروني مسجل مسبقاً لمستخدم آخر',
            'password.min' => 'يجب أن لا تقل كلمة المرور عن 8 خانات',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق',
        ];
    }
}
