@props([
    'note',
    'label',
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-900/60 border border-slate-800 rounded-2xl">
    <span class="text-xs text-slate-400">{{ $note }}</span>
    <x-admin.button icon="save" loading-text="جاري الحفظ...">{{ $label }}</x-admin.button>
</div>
