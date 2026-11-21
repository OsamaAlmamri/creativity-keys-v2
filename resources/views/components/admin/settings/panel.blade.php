@props([
    'tab',
    'active' => false,
])

{{-- One settings tab. Visible when the page-level settingsTabs state matches; server-rendered tab shows before Alpine boots. --}}
<section id="tab-panel-{{ $tab }}" aria-labelledby="settings-tab-{{ $tab }}"
    x-show="tab === @js($tab)" @unless($active) x-cloak @endunless>
    <form action="{{ route('admin.settings.update-tab', ['tab' => $tab]) }}" method="POST" enctype="multipart/form-data"
        class="space-y-8" data-unsaved-warning>
        @csrf
        {{ $slot }}
    </form>
</section>
