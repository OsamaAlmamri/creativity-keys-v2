@extends('admin.layouts.app')

@section('page_title', 'إدارة المستخدمين والصلاحيات')

@section('content')

    @php
        $roleOptions = [
            'manager' => 'مشرف فرع (Manager - إدارة الطلبات والخدمات والمعرض)',
            'admin' => 'مدير نظام كامل (Admin - كافة الصلاحيات والمستخدمين)',
        ];

        $editPayload = fn ($user) => [
            'action' => route('admin.users.update', $user),
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'role' => $user->role,
            'is_active' => (bool) $user->is_active,
            'is_self' => $user->id === auth()->id(),
        ];

        $reopenCreate = old('_bag') === 'create';
        $reopenEdit = old('_bag') === 'edit' && old('_edit_id');
        $reopenPayload = $reopenEdit ? [
            'action' => route('admin.users.update', old('_edit_id')),
            'id' => old('_edit_id'),
            'name' => old('name', ''),
            'email' => old('email', ''),
            'phone' => old('phone', ''),
            'role' => old('role', 'manager'),
            'is_active' => (bool) old('is_active'),
            'is_self' => (int) old('_edit_id') === auth()->id(),
        ] : [];
    @endphp

    <div class="space-y-8">

        <x-admin.page-header title="إدارة المستخدمين وصلاحيات لوحة التحكم"
            subtitle="إنشاء وتعديل حسابات المدراء والمشرفين المخولين بإدارة الموقع والطلبات">
            <x-slot:actions>
                <x-admin.button type="button" icon="plus" x-on:click="$dispatch('open-modal', 'create-user')">إضافة مستخدم جديد</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.filter-bar :action="route('admin.users.index')" placeholder="ابحث بالاسم أو البريد أو الجوال...">
            <x-admin.filter-select name="role" label="الصلاحية:" :options="['admin' => 'مدير النظام', 'manager' => 'مشرف فرع']" />
        </x-admin.filter-bar>

        <x-admin.card :padding="false">
            <x-admin.table>
                <x-slot:head>
                    <th scope="col" class="px-6 py-4">المستخدم</th>
                    <th scope="col" class="px-6 py-4">البريد الإلكتروني</th>
                    <th scope="col" class="px-6 py-4">الجوال</th>
                    <th scope="col" class="px-6 py-4">مستوى الصلاحية</th>
                    <th scope="col" class="px-6 py-4">الحالة</th>
                    <th scope="col" class="px-6 py-4">تاريخ الإنشاء</th>
                    <th scope="col" class="px-6 py-4 text-center">إجراءات</th>
                </x-slot:head>

                @foreach($users as $user)
                    <tr class="hover:bg-slate-800/40 transition-colors">
                        <td data-label="" class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-amber-400" aria-hidden="true">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <div class="font-bold text-white flex items-center gap-2">
                                    <span>{{ $user->name }}</span>
                                    @if($user->id === auth()->id())
                                        <x-badge variant="amber" size="xs">حسابك الحالي</x-badge>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td data-label="البريد الإلكتروني" class="px-6 py-4 whitespace-nowrap font-mono text-slate-300"><span dir="ltr">{{ $user->email }}</span></td>
                        <td data-label="الجوال" class="px-6 py-4 whitespace-nowrap font-mono text-slate-400"><span dir="ltr">{{ $user->phone ?? '—' }}</span></td>
                        <td data-label="الصلاحية" class="px-6 py-4 whitespace-nowrap">
                            @if($user->role === 'admin')
                                <x-badge variant="purple">مدير النظام الكامل (Admin)</x-badge>
                            @else
                                <x-badge variant="blue">مشرف فرع (Manager)</x-badge>
                            @endif
                        </td>
                        <td data-label="الحالة" class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="$user->is_active ? 'emerald' : 'red'">{{ $user->is_active ? 'نشط' : 'معطل' }}</x-badge>
                        </td>
                        <td data-label="تاريخ الإنشاء" class="px-6 py-4 whitespace-nowrap text-slate-400 font-mono">{{ $user->created_at->format('Y-m-d') }}</td>
                        <td data-label="" class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <x-admin.icon-button icon="edit" label="تعديل المستخدم {{ $user->name }}"
                                    x-on:click="$dispatch('open-modal', { name: 'edit-user', payload: {{ \Illuminate\Support\Js::from($editPayload($user)) }} })" />
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                        data-confirm-title="حذف المستخدم والصلاحيات" data-item-name="{{ $user->name }} ({{ $user->email }})"
                                        data-confirm-message="هل أنت متأكد من رغبتك في حذف حساب هذا المستخدم نهائياً؟ لن يتمكن من تسجيل الدخول للوحة التحكم مجدداً.">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف المستخدم {{ $user->name }}" class="btn-delete" />
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-admin.table>

            @if($users->hasPages())
                <div class="p-6 border-t border-slate-800">{{ $users->links() }}</div>
            @endif
        </x-admin.card>

    </div>

    <!-- Create User Modal -->
    <x-admin.modal name="create-user" title="إضافة مستخدم جديد" :open-on-load="$reopenCreate">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_bag" value="create">

            <x-admin.form.input bag="create" name="name" label="الاسم الكامل" required autofocus placeholder="مثال: خالد المنصور" autocomplete="off" />
            <x-admin.form.input bag="create" type="email" name="email" label="البريد الإلكتروني" required dir="ltr" placeholder="user@example.com" autocomplete="off" />
            <x-admin.form.input bag="create" name="phone" label="رقم الجوال (اختياري)" dir="ltr" inputmode="tel" placeholder="05XXXXXXXX" />
            <x-admin.form.select bag="create" name="role" label="مستوى الصلاحية" required :options="$roleOptions" value="manager" />
            <x-admin.form.input bag="create" type="password" name="password" label="كلمة المرور المؤقتة" required minlength="8"
                dir="ltr" autocomplete="new-password" hint="8 خانات على الأقل. اطلب من المستخدم تغييرها بعد أول دخول." />
            <x-admin.form.input bag="create" type="password" name="password_confirmation" label="تأكيد كلمة المرور" required minlength="8"
                dir="ltr" autocomplete="new-password" />
            <x-admin.form.checkbox bag="create" name="is_active" label="حساب نشط ومفعل فوراً" :checked="true" />

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-800">
                <x-admin.button type="button" variant="secondary" x-on:click="hide()">إلغاء</x-admin.button>
                <x-admin.button icon="plus" loading-text="جاري الإنشاء...">إنشاء المستخدم</x-admin.button>
            </div>
        </form>
    </x-admin.modal>

    <!-- Edit User Modal -->
    <x-admin.modal name="edit-user" title="تعديل بيانات المستخدم" :open-on-load="$reopenEdit" :payload="$reopenPayload">
        <form :action="payload.action" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_bag" value="edit">
            <input type="hidden" name="_edit_id" :value="payload.id">

            <x-admin.form.input bag="edit" name="name" label="الاسم الكامل" required autofocus x-model="payload.name" />
            <x-admin.form.input bag="edit" type="email" name="email" label="البريد الإلكتروني" required dir="ltr" x-model="payload.email" />
            <x-admin.form.input bag="edit" name="phone" label="رقم الجوال" dir="ltr" inputmode="tel" x-model="payload.phone" />
            <x-admin.form.select bag="edit" name="role" label="مستوى الصلاحية" required :options="$roleOptions" x-model="payload.role" x-bind:disabled="payload.is_self" />
            <x-admin.form.input bag="edit" type="password" name="password" label="تغيير كلمة المرور" minlength="8" dir="ltr"
                autocomplete="new-password" hint="اتركه فارغاً إذا كنت لا تريد تغيير كلمة المرور." />
            <x-admin.form.input bag="edit" type="password" name="password_confirmation" label="تأكيد كلمة المرور الجديدة" minlength="8"
                dir="ltr" autocomplete="new-password" />
            <x-admin.form.checkbox bag="edit" name="is_active" label="حساب نشط" x-model="payload.is_active" x-bind:disabled="payload.is_self" />

            {{-- Disabled fields are not submitted; the server keeps your own account an active admin anyway. --}}
            <template x-if="payload.is_self">
                <input type="hidden" name="role" value="admin">
            </template>
            <p x-show="payload.is_self" class="text-xs text-amber-400">لا يمكنك تغيير صلاحية أو حالة حسابك الحالي.</p>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-800">
                <x-admin.button type="button" variant="secondary" x-on:click="hide()">إلغاء</x-admin.button>
                <x-admin.button icon="check" loading-text="جاري الحفظ...">تحديث المستخدم</x-admin.button>
            </div>
        </form>
    </x-admin.modal>

@endsection
