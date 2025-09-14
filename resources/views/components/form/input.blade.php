<div class="mb-4">
    @if($label)
        <label class="block mb-1">{{ $label }}</label>
    @endif

    <input
        type="{{ $type }}"
        wire:model="{{ $model }}"
        placeholder="{{ $placeholder }}"
        class="w-full bg-gray-900 border-0 border-b border-gray-700 focus:border-blue-500 focus:outline-none p-3 text-gray-100"
    >

    @error($model)
        <span class="text-red-400 text-xs">{{ $message }}</span>
    @enderror
</div>
