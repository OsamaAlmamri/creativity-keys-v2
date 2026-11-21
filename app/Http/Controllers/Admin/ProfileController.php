<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * الملف الشخصي للمستخدم الحالي (متاح لكل المستخدمين بمن فيهم المشرفين).
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('profile', [
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
        ]);

        $user->fill($validated)->save();

        return redirect()->route('admin.profile.edit')->with('success', 'تم تحديث بيانات حسابك بنجاح.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8), 'different:current_password'],
        ], [
            'password.different' => 'يجب أن تختلف كلمة المرور الجديدة عن الحالية.',
        ]);

        $user = $request->user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        // Sign out other devices that were using the old password.
        Auth::logoutOtherDevices($validated['password']);
        $request->session()->regenerate();

        return redirect()->route('admin.profile.edit')->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }
}
