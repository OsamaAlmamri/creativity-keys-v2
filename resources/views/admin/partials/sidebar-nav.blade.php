@php
    $section = 'sidebar-section-title px-3 mb-1 text-[11px] font-bold text-ink-subtle';
    $divider = 'sidebar-section-divider hidden my-2 mx-auto w-6 h-px bg-line';
@endphp

<div class="space-y-1">
    <x-admin.sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="home">الرئيسية</x-admin.sidebar-link>
    <x-admin.sidebar-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')" icon="inbox"
        :badge="$unreadMessagesCount ?? 0">الطلبات والرسائل</x-admin.sidebar-link>
</div>

<div class="space-y-1">
    <div class="{{ $section }}">المحتوى</div>
    <div class="{{ $divider }}"></div>
    <x-admin.sidebar-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')" icon="key">الخدمات</x-admin.sidebar-link>
    <x-admin.sidebar-link :href="route('admin.service-categories.index')" :active="request()->routeIs('admin.service-categories.*')" icon="tag">أصناف الخدمات</x-admin.sidebar-link>
    <x-admin.sidebar-link :href="route('admin.articles.index')" :active="request()->routeIs('admin.articles.*')" icon="document">المقالات</x-admin.sidebar-link>
    <x-admin.sidebar-link :href="route('admin.gallery.index')" :active="request()->routeIs('admin.gallery.*')" icon="image">معرض الأعمال</x-admin.sidebar-link>
    <x-admin.sidebar-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')" icon="star">التقييمات</x-admin.sidebar-link>
</div>

<div class="space-y-1">
    <div class="{{ $section }}">الإعدادات</div>
    <div class="{{ $divider }}"></div>
    @can('manage-settings')
        <x-admin.sidebar-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" icon="cog" title="بيانات وإعدادات المحل">بيانات المحل</x-admin.sidebar-link>
        <x-admin.sidebar-link :href="route('admin.theme.index')" :active="request()->routeIs('admin.theme.*')" icon="palette" title="المظهر والثيم والخطوط">المظهر</x-admin.sidebar-link>
    @endcan
    <x-admin.sidebar-link :href="route('admin.profile.edit')" :active="request()->routeIs('admin.profile.*')" icon="user" title="حسابي وكلمة المرور">حسابي</x-admin.sidebar-link>
    @if(auth()->user()->isAdmin())
        <x-admin.sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users" title="المستخدمين والصلاحيات">المستخدمون</x-admin.sidebar-link>
        <x-admin.sidebar-link :href="route('admin.activity.index')" :active="request()->routeIs('admin.activity.*')" icon="clock">سجل النشاطات</x-admin.sidebar-link>
        <x-admin.sidebar-link :href="route('admin.system.index')" :active="request()->routeIs('admin.system.*')" icon="server">صيانة النظام</x-admin.sidebar-link>
    @endif
</div>
