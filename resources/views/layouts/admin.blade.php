@extends('layouts.app')

@section('robots', 'noindex, nofollow, noarchive')

@section('content')
    @php
        $links = [
            ['Dashboard', 'admin/dashboard', 'layout-dashboard'],
            ['Orders', 'admin/orders', 'shopping-bag'],
            ['Products', 'admin/products', 'package'],
            ['Reviews', 'admin/reviews', 'star'],
            ['Customers', 'admin/customers', 'users'],
            ['Newsletter', 'admin/newsletter', 'mail'],
            ['Settings', 'admin/settings', 'settings'],
        ];
    @endphp

    <div class="min-h-screen bg-white text-sm text-stone-900">
        <div id="overlay" class="fixed inset-0 z-30 hidden bg-stone-900/40 lg:hidden"></div>

        <aside id="sidebar"
            class="invisible fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-stone-200 bg-white px-4 py-6 transition-all duration-200 lg:visible lg:translate-x-0">
            <div class="flex items-center justify-between px-2">
                <img src="{{ asset('assets/logo/logo.png') }}" alt="Hair by Sharon" class="h-11 w-auto">
                <button type="button" id="close-menu" aria-label="Close menu"
                    class="cursor-pointer rounded-md p-1.5 text-stone-500 hover:bg-stone-100 lg:hidden">
                    <x-lucide-x class="size-5" aria-hidden="true" />
                </button>
            </div>

            <nav class="mt-6 flex-1 space-y-1" aria-label="Admin">
                @foreach ($links as [$label, $path, $icon])
                    <a href="{{ url($path) }}" @if (request()->is($path, $path . '/*')) aria-current="page" @endif
                        class="flex items-center gap-4 rounded-lg px-3 py-2.5 text-base text-stone-700 transition hover:bg-stone-100 aria-[current=page]:bg-stone-100 aria-[current=page]:font-medium aria-[current=page]:text-stone-900">
                        <x-dynamic-component :component="'lucide-' . $icon" class="size-5 shrink-0" aria-hidden="true" />
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="flex w-full cursor-pointer items-center gap-4 rounded-lg px-3 py-2.5 text-base text-red-600 transition hover:bg-red-50">
                        <x-lucide-log-out class="size-5 shrink-0" aria-hidden="true" />
                        Logout
                    </button>
                </form>
            @endif
        </aside>

        <div class="lg:pl-64">
            <div class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
                <header class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button type="button" id="open-menu" aria-label="Open menu" aria-controls="sidebar"
                            aria-expanded="false" class="cursor-pointer rounded-lg border border-stone-200 p-2 lg:hidden">
                            <x-lucide-menu class="size-5" aria-hidden="true" />
                        </button>
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">@yield('heading')</h1>
                    </div>

                    <div class="flex gap-2">
                        @yield('actions')
                    </div>
                </header>

                <main class="mt-8 space-y-6">
                    @yield('admin-content')
                </main>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const openMenu = document.getElementById('open-menu');
        const closeMenu = document.getElementById('close-menu');

        const setMenu = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            sidebar.classList.toggle('invisible', !open);
            overlay.classList.toggle('hidden', !open);
            openMenu.setAttribute('aria-expanded', open);
        };

        openMenu.addEventListener('click', () => setMenu(true));
        closeMenu.addEventListener('click', () => setMenu(false));
        overlay.addEventListener('click', () => setMenu(false));
        document.addEventListener('keydown', (event) => event.key === 'Escape' && setMenu(false));
    </script>
@endpush
