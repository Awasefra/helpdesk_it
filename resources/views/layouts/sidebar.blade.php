<aside id="hs-application-sidebar" class="hs-overlay  [--auto-close:lg]
hs-overlay-open:translate-x-0
-translate-x-full transition-all duration-300 transform
w-65 h-full
hidden
fixed inset-y-0 start-0 z-60
bg-white border-e border-gray-200
lg:block lg:translate-x-0 lg:end-auto lg:bottom-0
dark:bg-neutral-800 dark:border-neutral-700" role="dialog" tabindex="-1" aria-label="Sidebar">
    <div class="relative flex flex-col h-full max-h-full">
        <div class="px-6 pt-2 flex items-center">
            <!-- Logo -->
            <a class="flex-none rounded-xl text-xl inline-block font-semibold focus:outline-hidden focus:opacity-80"
                href="{{ route('home') }}" aria-label="NgalamStore">
                <img src="{{ asset('icon-nav.svg') }}" class="w-48">
            </a>
            <!-- End Logo -->
        </div>

        <!-- Content -->
        <div
            class="h-full overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">
            <nav class="hs-accordion-group p-3 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
                <ul class="flex flex-col space-y-1">
                    <ul class="flex flex-col space-y-1">
                        {{-- Dashboard --}}
                        <li>
                            <x-sidebar.item href="{{ route('home') }}" label="Dashboard" :active="Request::is('home*')">
                                <x-icons.home />
                            </x-sidebar.item>
                        </li>


                        {{-- Example (Accordion) --}}
                        {{-- <x-sidebar.accordion label="Produk" :active="Request::is('products*')">

                            <x-slot:slot>
                                <x-icons.box />
                            </x-slot:slot>

                            <x-slot:subitems>
                                <x-sidebar.item href="{{ route('products.product-items.index') }}" label="Produk Item"
                                    :active="Request::is('products/product-items*')">
                                </x-sidebar.item>

                                <x-sidebar.item href="{{ route('products.product-variants.index') }}"
                                    label="Produk Varian" :active="Request::is('products/product-variants*')">
                                </x-sidebar.item>
                            </x-slot:subitems>
                        </x-sidebar.accordion> --}}

                    </ul>
                </ul>
            </nav>
        </div>
        <!-- End Content -->
    </div>
</aside>