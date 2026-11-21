{{-- Flash message after a form submission. Announced politely; hides itself (resources/js/public/toast.js). --}}
@if(session('success'))
    <div id="flash-toast" role="status" aria-live="polite" data-autodismiss="6000"
        class="fixed inset-x-4 z-50 flex items-start gap-3 rounded-2xl bg-emerald-700 p-4 text-white shadow-2xl md:inset-x-auto md:start-6 md:max-w-md bottom-[calc(5.5rem+env(safe-area-inset-bottom))] md:bottom-6">
        <x-icon name="check-circle" class="mt-0.5 w-6 h-6 shrink-0" />
        <div class="flex-1">
            <p class="text-base font-bold">تم بنجاح!</p>
            <p class="text-sm text-white/90">{{ session('success') }}</p>
        </div>
        <button type="button" data-dismiss-toast aria-label="إغلاق التنبيه" class="rounded-lg p-1 text-white/80 hover:text-white">
            <x-icon name="close" class="w-5 h-5" />
        </button>
    </div>
@endif
