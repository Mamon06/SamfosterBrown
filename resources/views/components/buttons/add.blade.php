@props(['icon' => 'plus', 'wireClick' => null, 'href' => null])


@if ($href)
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'h-8 px-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-md text-xs font-medium transition-all duration-300 flex items-center gap-1 shadow-sm hover:shadow-md transform hover:scale-105']) }}>
        <i class="fas fa-{{ $icon }} mr-2"></i> {{ $slot }}
    </a>
@else
    <button type="button"
        {{ $attributes->merge(['class' => 'h-8 px-3 text-sm tracking-wide text-white capitalize transition-colors duration-200 transform bg-indigo-500 rounded-md dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:bg-indigo-700 hover:bg-indigo-600 focus:outline-none focus:bg-indigo-500 focus:ring focus:ring-indigo-300 focus:ring-opacity-50']) }}>
        <i class="fas fa-{{ $icon }} mr-2"></i> {{ $slot }}
    </button>
@endif
