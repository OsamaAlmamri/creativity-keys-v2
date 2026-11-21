@props([
    'resource',   // key in BulkActionController::RESOURCES
    'actions',    // [action => [label, icon, variant]]
    'noun' => 'عنصر',
])

{{-- Appears when rows are selected (inside an x-data="bulkSelect(...)" scope). --}}
<div x-show="selected.length > 0" x-cloak x-transition.opacity
    class="sticky top-20 z-20 flex flex-wrap items-center justify-between gap-3 p-3 rounded-2xl bg-surface/95 border border-amber-500/40 shadow-(--admin-shadow-pop) backdrop-blur-md"
    role="region" aria-label="إجراءات العناصر المحددة">
    <div class="flex items-center gap-3 text-xs font-bold text-ink">
        <span aria-live="polite"><span x-text="selected.length"></span> {{ $noun }} محدد</span>
        <button type="button" x-on:click="clear()" class="text-ink-muted hover:text-ink underline-offset-4 hover:underline">إلغاء التحديد</button>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @foreach($actions as $action => [$label, $icon, $variant])
            @continue($action === 'delete' && ! auth()->user()?->can('delete-content'))
            <form method="POST" action="{{ route('admin.bulk', $resource) }}"
                @if($action === 'delete')
                    class="confirm-delete-form" data-confirm-title="حذف العناصر المحددة"
                    data-confirm-message="سيتم حذف جميع العناصر المحددة نهائياً، ولا يمكن التراجع عن ذلك."
                    x-bind:data-item-name="selected.length + ' {{ $noun }}'"
                @endif>
                @csrf
                <input type="hidden" name="action" value="{{ $action }}">
                <template x-for="id in selected" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <x-admin.button size="sm" :variant="$variant" :icon="$icon">{{ $label }}</x-admin.button>
            </form>
        @endforeach
    </div>
</div>
