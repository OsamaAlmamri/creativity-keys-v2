{{-- Toast notifications. Flash messages are pushed on load; JS can call window.adminToast(message, type). --}}
<div x-data
    x-init="
        @if(session('success')) $store.toasts.push(@js(session('success')), 'success'); @endif
        @if(session('info')) $store.toasts.push(@js(session('info')), 'info'); @endif
        @if(session('error')) $store.toasts.push(@js(session('error')), 'error', 9000); @endif
    "
    class="fixed bottom-4 end-4 start-4 sm:start-auto z-[60] flex flex-col gap-3 sm:w-96 pointer-events-none">
    <template x-for="toast in $store.toasts.items" :key="toast.id">
        <div x-show="true" x-transition.opacity.duration.200ms
            :role="toast.type === 'error' ? 'alert' : 'status'"
            :aria-live="toast.type === 'error' ? 'assertive' : 'polite'"
            class="pointer-events-auto p-4 rounded-2xl border shadow-2xl backdrop-blur-md flex items-start gap-3 text-xs sm:text-sm font-bold"
            :class="{
                'bg-emerald-950/90 border-emerald-500/40 text-emerald-300': toast.type === 'success',
                'bg-red-950/90 border-red-500/40 text-red-300': toast.type === 'error',
                'bg-slate-900/95 border-slate-700 text-slate-200': toast.type === 'info',
            }">
            <span class="shrink-0 mt-0.5">
                <template x-if="toast.type === 'success'"><x-admin.icon name="check-circle" class="w-5 h-5" /></template>
                <template x-if="toast.type === 'error'"><x-admin.icon name="alert" class="w-5 h-5" /></template>
                <template x-if="toast.type === 'info'"><x-admin.icon name="info" class="w-5 h-5" /></template>
            </span>
            <p class="flex-1 leading-relaxed" x-text="toast.message"></p>
            <button type="button" x-on:click="$store.toasts.dismiss(toast.id)" class="shrink-0 p-1 opacity-70 hover:opacity-100" aria-label="إغلاق التنبيه">
                <x-admin.icon name="close" />
            </button>
        </div>
    </template>
</div>
