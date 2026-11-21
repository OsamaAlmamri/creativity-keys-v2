@props([
    'name',
    'class' => 'w-4 h-4',
])

{{-- Admin alias of the shared icon set (resources/views/components/icon.blade.php). --}}
<x-icon :name="$name" :class="$class" {{ $attributes }} />
