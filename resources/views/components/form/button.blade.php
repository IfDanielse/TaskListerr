@php
    $colors = [
        'blue' => 'bg-blue-600 hover:bg-blue-500 text-white',
        'gray' => 'bg-gray-700 hover:bg-gray-600 text-white',
        'green' => 'bg-green-600 hover:bg-green-500 text-white',
        'red' => 'bg-red-600 hover:bg-red-500 text-white',
        'yellow' => 'bg-yellow-500 hover:bg-yellow-400 text-white',
        'white' => 'bg-white hover:bg-gray-100 text-gray-800 border border-gray-300',
        'pink' => 'bg-pink-800 hover:bg-pink-600 text-white',
    ];

    $classes = ($full ? 'w-full ' : '') . ($colors[$color] ?? $colors['blue']) . ' px-4 py-2.5 rounded-lg font-medium transition-transform duration-75';
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge([
        'class' => $classes,
        'onmouseover' => 'this.classList.add("tremble")',
        'onmouseout' => 'this.classList.remove("tremble")'
    ]) }}>
    {{ $slot }}
</button>

<style>
@keyframes tremble-animation {
    0%   { transform: translate(0,0) rotate(0deg); }
    10%  { transform: translate(-2px,1px) rotate(-1deg); }
    20%  { transform: translate(2px,-1px) rotate(1deg); }
    30%  { transform: translate(-3px,2px) rotate(-2deg); }
    40%  { transform: translate(3px,-2px) rotate(2deg); }
    50%  { transform: translate(-2px,1px) rotate(-1deg); }
    60%  { transform: translate(2px,-1px) rotate(1deg); }
    70%  { transform: translate(-3px,2px) rotate(-2deg); }
    80%  { transform: translate(3px,-2px) rotate(2deg); }
    90%  { transform: translate(-1px,1px) rotate(-1deg); }
    100% { transform: translate(0,0) rotate(0deg); }
}

.tremble {
    animation: tremble-animation 1.4s infinite;
}
</style>
