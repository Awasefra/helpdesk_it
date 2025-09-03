@props([
'href',
'label',
'active' => false,
])

<a href="{{ $href }}" class="{{ $active ? 'active' : '' }}
          [&.active]:bg-blue-600 [&.active]:text-white [&.active]:font-bold
          flex items-center p-2 mr-1 text-gray-900 rounded-lg dark:text-white 
          hover:bg-gray-100 dark:hover:bg-gray-700 group">

    {{-- Slot khusus untuk ikon --}}
    {{ $slot }}

    <span class="ms-3">{{ $label }}</span>
</a>