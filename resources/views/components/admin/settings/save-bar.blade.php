@props([
    'note',
    'label',
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-surface/60 border border-line rounded-2xl">
    <span class="text-xs text-ink-muted">{{ $note }}</span>
    <x-admin.button icon="save" loading-text="جاري الحفظ...">{{ $label }}</x-admin.button>
</div>
