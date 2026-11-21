@props([
    'sortUrl' => null, // enables drag-to-reorder: rows need data-sort-id, x-sort:item and an x-admin.sort-handle
])

{{--
    Responsive data table. Give each <td> a data-label="..." so that below 768px
    the row turns into a stacked card (see .admin-table in resources/css/admin.css).
--}}
<div class="overflow-x-auto">
    <table {{ $attributes->merge(['class' => 'admin-table w-full text-start text-xs']) }}>
        @isset($head)
            <thead class="bg-surface-raised text-ink-muted font-bold border-b border-line">
                <tr>{{ $head }}</tr>
            </thead>
        @endisset
        <tbody class="divide-y divide-line"
            @if($sortUrl) x-data="sortableList(@js($sortUrl))" x-sort="persist()" :aria-busy="saving.toString()" @endif>
            {{ $slot }}
        </tbody>
    </table>
</div>
