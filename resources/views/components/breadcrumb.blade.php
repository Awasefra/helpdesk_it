<nav class="flex gap-4" aria-label="Breadcrumb">
    <button type="button"
        class="size-8 flex justify-center items-center gap-x-2 border border-gray-200 text-gray-800 hover:text-gray-500 rounded-lg focus:outline-hidden focus:text-gray-500 disabled:opacity-50 lg:hidden disabled:pointer-events-none dark:border-neutral-700 dark:text-neutral-200 dark:hover:text-neutral-500 dark:focus:text-neutral-500"
        aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-application-sidebar"
        aria-label="Toggle navigation" data-hs-overlay="#hs-application-sidebar">
        <span class="sr-only">Toggle Navigation</span>
        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="18" height="18" x="3" y="3" rx="2" />
            <path d="M15 3v18" />
            <path d="m8 9 3 3-3 3" />
        </svg>
    </button>
    <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse whitespace-nowrap">
        {{-- Home --}}
        <li class="inline-flex items-center">
            <a href="{{ url('/') }}"
                class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600 dark:text-neutral-400 dark:hover:text-blue-500">
                <svg class="w-4 h-4 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path d="M3 9.75 12 3l9 6.75V21a.75.75 0 0 1-.75.75H3.75A.75.75 0 0 1 3 21V9.75z" />
                    <path d="M9 22V12h6v10" />
                </svg>
                Home
            </a>
        </li>

        {{-- Segments selain home --}}
        @if (!Request::is('home*'))
        @php
        $segments = request()->segments();
        $url = '';
        $last = end($segments);
        $count = count($segments);
        $i = 0;
        @endphp

        @foreach ($segments as $segment)
        @php
        $i++;
        $url .= '/' . $segment;
        $label = ucwords(str_replace(['-', '_'], ' ', $segment));
        @endphp

        @if ($i != $count)
        <li>
            <div class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 dark:text-neutral-600 mx-1" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ url($url) }}"
                    class="ms-1 text-sm font-medium text-gray-500 hover:text-blue-600 dark:text-neutral-400 dark:hover:text-blue-500 truncate">
                    {{ $label }}
                </a>
            </div>
        </li>
        @else
        <li aria-current="page">
            <div class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 dark:text-neutral-600 mx-1" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 5l7 7-7 7" />
                </svg>
                <span class="ms-1 text-sm font-semibold text-gray-800 dark:text-neutral-200 truncate">
                    {{ $label }}
                </span>
            </div>
        </li>
        @endif
        @endforeach
        @endif
    </ol>
</nav>