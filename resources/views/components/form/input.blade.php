@props([
    'id' => null,
    'label' => null,
    'icon' => null,
    'type' => 'text',
    'error' => null,
    'wireModel' => null, // Default to null to avoid undefined variable
])

<div class="space-y-2 mt-3">
    {{-- Label --}}
    <label for="{{ $id }}" class="block text-sm text-gray-700 capitalize dark:text-gray-200">
        @if ($icon)
            <i class="fas fa-{{ $icon }} text-green-500 mr-2 text-xs"></i>
        @endif
        {{ $label }}
    </label>

    {{-- Input with real-time validation --}}
    <input id="{{ $id }}" type="{{ $type }}"
        {{ $attributes->merge([
            'class' =>
                'block w-full px-3 py-2 mt-2 text-gray-600 placeholder-gray-400 bg-white border border-gray-200 rounded-md focus:border-indigo-400 focus:outline-none focus:ring focus:ring-indigo-300 focus:ring-opacity-40' .
                ($error ? ' border-red-400 ring-2 ring-red-100' : ''),
        ]) }}
        @if ($wireModel) wire:model.live="{{ $wireModel }}" @endif>

    {{-- Error Message --}}
    @if ($error)
        <p class="text-red-500 text-xs mt-1 flex items-center animate-fade-in">
            <i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}
        </p>
    @endif
</div>
