@php
$colors = [
    'success' => 'bg-green-500 text-white border-green-400',
    'error' => 'bg-red-500 text-white border-red-400',
    'info' => 'bg-blue-500 text-white border-blue-400',
    'warning' => 'bg-yellow-400 text-gray-900 border-yellow-300',
];
$classes = $colors[$type] ?? $colors['info'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-init="setTimeout(() => show = false, 4000)"
    class="fixed top-5 right-5 px-6 py-3 rounded-lg shadow-lg border-l-4 font-bold transition transform hover:scale-105 animate-bounce"
    :class="'{{ $classes }}'"
>
    {{ $message }}
</div>
