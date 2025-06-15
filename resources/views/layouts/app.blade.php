<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Мета-тег CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Наше кафе')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col h-full">

{{-- Хедер --}}
<header class="bg-white shadow-sm">
    <nav class="flex items-center justify-between p-6 mx-auto max-w-7xl lg:px-8" aria-label="Global">
        <div class="flex lg:flex-1">
            <a href="{{ route('home') }}" class="-m-1.5 p-1.5">
                <span class="sr-only">Наше кафе</span>
                <img class="w-auto h-8" src="https://www.svgrepo.com/show/306788/cafe.svg" alt="Логотип">
                {{-- <img class="w-auto h-8" src="{{ asset('images/logo.svg') }}" alt="Логотип CafeHub"> --}}
            </a>
        </div>
        {{-- Кнопка мобильного меню --}}
        <div class="flex lg:hidden">
            <button type="button" id="mobile-menu-button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700">
                <span class="sr-only">Открыть главное меню</span>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
        {{-- Навигация для десктопа --}}
        <div class="hidden lg:flex lg:gap-x-12">
            <a href="{{ route('home') }}" class="text-sm font-semibold leading-6 text-gray-900">Главная</a>
            <a href="{{ route('menu') }}" class="text-sm font-semibold leading-6 text-gray-900">Меню</a>
            <a href="{{ route('about') }}" class="text-sm font-semibold leading-6 text-gray-900">О нас</a>
            <a href="{{ route('contact.form') }}" class="text-sm font-semibold leading-6 text-gray-900">Контакты</a>
        </div>
        <div class="hidden lg:flex lg:flex-1 lg:justify-end">
             @auth
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold leading-6 text-gray-900">Админ-панель <span aria-hidden="true">→</span></a>
            @else
                <a href="{{ route('login') }}" class="text-sm font-semibold leading-6 text-gray-900">Войти <span aria-hidden="true">→</span></a>
            @endauth
        </div>
    </nav>
    {{-- Мобильное меню --}}
    <div class="hidden lg:hidden" id="mobile-menu" role="dialog" aria-modal="true">
        <div class="fixed inset-0 z-50"></div>
        <div class="fixed inset-y-0 right-0 z-50 w-full px-6 py-6 overflow-y-auto bg-white sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="-m-1.5 p-1.5">
                    <span class="sr-only">Наше кафе</span>
                    <img class="w-auto h-8" src="https://www.svgrepo.com/show/306788/cafe.svg" alt="">
                    {{-- <img class="w-auto h-8" src="{{ asset('images/logo.svg') }}" alt="Логотип CafeHub"> --}}
                </a>
                <button type="button" id="close-mobile-menu-button" class="-m-2.5 rounded-md p-2.5 text-gray-700">
                    <span class="sr-only">Закрыть меню</span>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="flow-root mt-6">
                <div class="-my-6 divide-y divide-gray-500/10">
                    <div class="py-6 space-y-2">
                        <a href="{{ route('home') }}" class="block px-3 py-2 -mx-3 text-base font-semibold leading-7 text-gray-900 rounded-lg hover:bg-gray-50">Главная</a>
                        <a href="{{ route('menu') }}" class="block px-3 py-2 -mx-3 text-base font-semibold leading-7 text-gray-900 rounded-lg hover:bg-gray-50">Меню</a>
                        <a href="{{ route('about') }}" class="block px-3 py-2 -mx-3 text-base font-semibold leading-7 text-gray-900 rounded-lg hover:bg-gray-50">О нас</a>
                        <a href="{{ route('contact.form') }}" class="block px-3 py-2 -mx-3 text-base font-semibold leading-7 text-gray-900 rounded-lg hover:bg-gray-50">Контакты</a>
                    </div>
                    <div class="py-6">
                         @auth
                            <a href="{{ route('admin.dashboard') }}" class="-mx-3 block rounded-lg px-3 py-2.5 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50">Админ-панель</a>
                        @else
                            <a href="{{ route('login') }}" class="-mx-3 block rounded-lg px-3 py-2.5 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50">Войти</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Основной контент страницы --}}
<main class="flex-grow">
    <div class="py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
        @yield('content')
    </div>
</main>

{{-- Футер --}}
<footer class="bg-white">
    <div class="px-6 py-6 mx-auto max-w-7xl md:flex md:items-center md:justify-between lg:px-8">
        <div class="mt-8 md:order-1 md:mt-0">
            <p class="text-xs leading-5 text-center text-gray-500">
                © {{ date('Y') }} CafeHub. Все права защищены.
            </p>
        </div>
    </div>
</footer>

{{-- Простой JS для мобильного меню --}}
<script>
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.remove('hidden');
    });
    document.getElementById('close-mobile-menu-button').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.add('hidden');
    });
</script>

</body>
</html>