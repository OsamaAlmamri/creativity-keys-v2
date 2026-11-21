{{-- Site header: logo, main navigation, theme toggle and contact buttons. $navItems comes from layouts/app. --}}
@php
    $isSticky = \App\Models\Setting::get('header_style', 'sticky') === 'sticky';
    $allowVisitorToggle = (bool) \App\Models\Setting::get('theme_visitor_toggle', '1');
    $showHeaderContactButtons = (bool) \App\Models\Setting::get('show_header_contact_buttons', '1');
@endphp

<header @class([
    'z-40 border-b border-line bg-surface/95 shadow-xs backdrop-blur-md',
    'sticky top-0' => $isSticky,
    'relative' => ! $isSticky,
])>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">
            <!-- Logo & name -->
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3 transition-opacity hover:opacity-85">
                @if(!empty($settings['site_logo']))
                    <x-site-logo :src="$settings['site_logo']" :alt="$site->name()" :size="44"
                        class="h-11 w-11 rounded-xl border border-line bg-surface object-contain p-0.5 shadow-sm" />
                @endif
                <span class="flex flex-col items-start">
                    <span class="block text-xl font-extrabold leading-tight text-ink sm:text-2xl">{{ $site->name() }}</span>
                    <span class="mt-0.5 block text-[11px] font-bold leading-none text-accent">
                        - {{ $settings['site_tagline'] ?? 'لخدمات الأقفال والأمان' }} -
                    </span>
                </span>
            </a>

            <!-- Desktop navigation -->
            <nav aria-label="القائمة الرئيسية" class="hidden items-center gap-5 lg:flex xl:gap-7">
                @foreach($navItems as $item)
                    @continue(! ($item['desktop'] ?? true))
                    <x-nav-link :href="$item['href']" :section="$item['section'] ?? null" :active="$item['active'] ?? false">
                        {{ $item['label'] }}
                    </x-nav-link>
                @endforeach
            </nav>

            <!-- Actions -->
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                @if($allowVisitorToggle)
                    <button type="button" onclick="window.toggleSiteTheme()" aria-label="تبديل المظهر"
                        class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-line bg-surface-hover text-ink/85 shadow-xs transition-colors hover:text-ink">
                        <x-icon name="sun" class="theme-icon-sun w-5 h-5 text-amber-500" />
                        <x-icon name="moon" class="theme-icon-moon w-5 h-5 text-blue-400" />
                    </button>
                @endif

                <div class="hidden items-center gap-3 lg:flex">
                    @if($showHeaderContactButtons)
                        <a href="{{ $site->whatsappUrl('مرحباً، أحتاج خدمة مفاتيح عاجلة') }}" target="_blank" rel="noopener noreferrer"
                            class="group inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs font-bold text-emerald-700 shadow-xs transition-all hover:bg-emerald-600 hover:text-white dark:text-emerald-400">
                            <x-icon name="whatsapp" class="w-4 h-4" />
                            <span>واتساب</span>
                        </a>

                        <a href="{{ $site->telUrl() }}"
                            class="inline-flex items-center gap-2 rounded-full bg-brand-primary px-4 py-2.5 text-xs font-extrabold text-on-brand shadow-brand transition-all hover:brightness-105 xl:text-sm">
                            <span class="h-2 w-2 rounded-full bg-on-brand animate-ping" aria-hidden="true"></span>
                            <span>اتصال طوارئ 24/7</span>
                        </a>
                    @else
                        <a href="{{ route('home') }}#contact"
                            class="inline-flex items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-bold text-on-brand shadow-brand transition-all hover:brightness-105">
                            اطلب الخدمة
                        </a>
                    @endif
                </div>

                <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="فتح القائمة"
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-surface-hover text-ink lg:hidden">
                    <x-icon name="menu" class="w-6 h-6" data-menu-icon="open" />
                    <x-icon name="close" class="hidden w-6 h-6" data-menu-icon="close" />
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <nav id="mobile-menu" aria-label="القائمة" hidden class="border-t border-line bg-surface px-4 pb-6 pt-3 lg:hidden">
        <ul class="space-y-1">
            @foreach($navItems as $item)
                <li>
                    <x-nav-link variant="mobile" :href="$item['href']" :section="$item['section'] ?? null" :active="$item['active'] ?? false">
                        {{ $item['label'] }}
                    </x-nav-link>
                </li>
            @endforeach
        </ul>

        @if($showHeaderContactButtons)
            <x-cta-buttons class="mt-4 grid grid-cols-2 [&>a]:w-full" size="sm" call-label="اتصال طوارئ 24 ساعة"
                whatsapp-label="واتساب" whatsapp-text="مرحباً، أحتاج خدمة مفاتيح عاجلة" />
        @endif
    </nav>
</header>
