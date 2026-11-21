{{--
    Global confirmation dialog (Alpine `confirmDialog`, see resources/js/admin.js).
    Intercepts every DELETE form and forms with .confirm-delete-form / [data-confirm-delete].
    Configure per form: data-confirm-title, data-confirm-message, data-item-name,
    data-confirm-text, data-confirm-variant="danger|warning".
--}}
<div x-data="confirmDialog" x-show="open" x-cloak
    x-on:keydown.escape.window="open && cancel()"
    class="fixed inset-0 z-[55]"
    role="alertdialog" aria-modal="true" aria-labelledby="confirm-dialog-title" aria-describedby="confirm-dialog-message">

    <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm pointer-events-none" aria-hidden="true"
        x-show="open" x-transition.opacity></div>

    <div class="relative h-full w-full flex items-center justify-center p-4" x-on:click.self="cancel()">
        <div x-show="open" x-trap.noscroll.inert="open"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-md rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-7 shadow-2xl text-center">

            <div class="mx-auto w-16 h-16 rounded-2xl border flex items-center justify-center mb-4"
                :class="variant === 'warning' ? 'bg-amber-500/10 border-amber-500/20 text-amber-400' : 'bg-red-500/10 border-red-500/20 text-red-500'">
                <template x-if="variant === 'warning'"><x-admin.icon name="refresh" class="w-8 h-8" /></template>
                <template x-if="variant !== 'warning'"><x-admin.icon name="trash" class="w-8 h-8" /></template>
            </div>

            <h3 id="confirm-dialog-title" class="text-base sm:text-lg font-black text-white mb-2" x-text="title">تأكيد الحذف النهائي</h3>

            <div x-show="itemName" class="mb-3">
                <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-800/90 border border-slate-700/60 text-xs font-bold text-amber-400 max-w-full truncate"
                    x-text="itemName"></span>
            </div>

            <p id="confirm-dialog-message" class="text-xs text-slate-400 leading-relaxed mb-6 px-2" x-text="message"></p>

            <div class="flex items-center gap-3">
                <button type="button" x-on:click="confirm()" :disabled="busy" :aria-busy="busy"
                    class="flex-1 py-3 px-4 rounded-xl text-white font-black text-xs transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                    :class="variant === 'warning' ? 'bg-amber-500 hover:bg-amber-400' : 'bg-red-600 hover:bg-red-500'">
                    <svg x-show="busy" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="busy ? 'جاري التنفيذ...' : confirmText"></span>
                </button>

                {{-- Cancel gets initial focus so Enter never triggers a destructive action by accident. --}}
                <button type="button" x-on:click="cancel()" :disabled="busy" autofocus
                    class="flex-1 py-3 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-bold text-xs transition-colors border border-slate-700/80">
                    إلغاء
                </button>
            </div>
        </div>
    </div>
</div>
