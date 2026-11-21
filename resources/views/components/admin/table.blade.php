{{--
    Responsive data table. Give each <td> a data-label="..." so that below 768px
    the row turns into a stacked card (see .admin-table in resources/css/admin.css).
--}}
<div class="overflow-x-auto">
    <table {{ $attributes->merge(['class' => 'admin-table w-full text-start text-xs']) }}>
        @isset($head)
            <thead class="bg-slate-950/60 text-slate-400 font-bold border-b border-slate-800">
                <tr>{{ $head }}</tr>
            </thead>
        @endisset
        <tbody class="divide-y divide-slate-800">
            {{ $slot }}
        </tbody>
    </table>
</div>
