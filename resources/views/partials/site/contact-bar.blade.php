{{--
    Quick contact. Phones: a bottom bar (call | WhatsApp) that never covers content (the body gets matching padding).
    Wider screens: a small floating pair on the end side, away from the right-aligned RTL headings.
--}}
@if($showFloating)
    <div role="group" aria-label="تواصل سريع"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface/95 px-3 pt-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_-12px_rgb(0_0_0/0.35)] backdrop-blur-md md:hidden">
        <x-cta-buttons class="grid grid-cols-2 gap-2 [&>a]:w-full" call-label="اتصال" whatsapp-label="واتساب"
            whatsapp-text="السلام عليكم، أحتاج مساعدة أو خدمة مفاتيح" />
    </div>

    <div role="group" aria-label="تواصل سريع" class="fixed bottom-6 end-6 z-40 hidden flex-col items-center gap-2.5 md:flex">
        <a href="{{ $site->whatsappUrl('السلام عليكم، أحتاج مساعدة أو خدمة مفاتيح') }}" target="_blank" rel="noopener noreferrer"
            aria-label="تواصل عبر الواتساب" title="واتساب"
            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-[#25D366]/30 transition-all duration-300 hover:-translate-y-1 hover:bg-[#1EBE5D]">
            <x-icon name="whatsapp" class="w-6 h-6" />
        </a>
        <a href="{{ $site->telUrl() }}" aria-label="اتصل بنا" title="اتصال مباشر"
            class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-primary text-on-brand shadow-brand transition-all duration-300 hover:-translate-y-1 hover:brightness-105">
            <x-icon name="phone" class="w-5 h-5" />
        </a>
    </div>
@endif

<button type="button" id="backToTop" aria-label="الرجوع للأعلى"
    @class([
        'fixed end-4 z-40 flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-line bg-surface text-ink shadow-lg shadow-slate-900/10 transition-all duration-300 hover:bg-surface-hover md:end-6 md:h-12 md:w-12',
        'opacity-0 invisible pointer-events-none',
        // Sit above the phone contact bar / the desktop floating pair.
        'bottom-[calc(5rem+env(safe-area-inset-bottom))] md:bottom-[9.5rem]' => $showFloating,
        'bottom-6' => ! $showFloating,
    ])>
    <x-icon name="arrow-up" class="w-5 h-5" />
</button>
