@props([
'label',
'active' => false,
])

<li class="hs-accordion" id="{{ Str::slug($label) }}">
    <button type="button" class="hs-accordion-toggle w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 
               text-sm text-gray-800 rounded-lg hover:bg-gray-100 
               focus:outline-hidden focus:bg-gray-100 
               dark:bg-neutral-800 dark:hover:bg-neutral-700 
               dark:focus:bg-neutral-700 dark:text-neutral-200" aria-expanded="{{ $active ? 'true' : 'false' }}"
        aria-controls="{{ Str::slug($label) }}-child">

        {{-- Slot ikon utama --}}
        {{ $slot }}

        <span class="ms-3">{{ $label }}</span>

        {{-- panah buka/tutup --}}
        <svg class="hs-accordion-active:block ms-auto hidden size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
            stroke="currentColor" stroke-width="2">
            <path d="m18 15-6-6-6 6" />
        </svg>
        <svg class="hs-accordion-active:hidden ms-auto block size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
            stroke="currentColor" stroke-width="2">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>

    <div id="{{ Str::slug($label) }}-child"
        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ $active ? '' : 'hidden' }}"
        role="region" aria-labelledby="{{ Str::slug($label) }}">
        <ul class="ps-8 pt-1 space-y-1">
            {{ $subitems }}
        </ul>
    </div>
</li>