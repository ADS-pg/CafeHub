@extends('layouts.app')

@section('title', $page->title)

@section('content')

<div class="p-8 bg-white rounded-lg shadow sm:p-12">

    {{-- Заголовок и основной текст с фото --}}
    <div class="max-w-3xl mx-auto text-center">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
            {{ $page->title }}
        </h1>
    </div>

    <div class="grid max-w-5xl grid-cols-1 mx-auto mt-16 lg:grid-cols-2 gap-x-8 gap-y-16">
        <div class="flex items-start">
            <img class="object-cover w-full rounded-xl aspect-square"
                 src="{{ asset('images/about-us-photo.jpg') }}"
                 alt="Интерьер кафе CafeHub">
        </div>

        <div>
            {{-- Вместо прямого вывода используется рендерер блоков.
                Он будет перебирать JSON-контент и подключать нужные шаблоны.--}}
            <div class="prose prose-lg text-gray-600 max-w-none">
                @if(isset($page->content['blocks']) && is_array($page->content['blocks']))
                    @foreach($page->content['blocks'] as $block)
                        @if(isset($block['type']) && view()->exists('blocks.' . $block['type']))
                            @include('blocks.' . $block['type'], ['data' => (object)$block['data']])
                        @endif
                    @endforeach
                @else
                    <p>Содержимое для этой страницы еще не добавлено.</p>
                @endif
            </div>
        </div>
    </div>

    {{--  Карта  --}}
    @if($page->latitude && $page->longitude)

        <div class="my-12 border-t border-gray-200 sm:my-16">
            <div class="max-w-3xl mx-auto mt-12 text-center sm:mt-16">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Мы на карте</h2>
            </div>
            
            <div class="max-w-5xl mx-auto mt-12">
                <div id="map-container" class="relative rounded-lg shadow-xl ring-1 ring-gray-900/10" style="width: 100%; height: 450px;">
                    <div id="map-loader" class="absolute inset-0 z-10 flex items-center justify-center bg-white rounded-lg">
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto border-t-2 border-b-2 border-indigo-500 rounded-full animate-spin"></div>
                            <p class="mt-4 text-gray-600">Загрузка карты...</p>
                        </div>
                    </div>
                    <div id="map" class="absolute inset-0 z-0 rounded-lg"></div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
    @if($page->latitude && $page->longitude)
        {{-- Скрипты для карты --}}
        <script>
            window.initYandexMap = function() {
                ymaps.ready(function () {
                    const map = new ymaps.Map('map', {
                        center: [{{ (float)$page->latitude }}, {{ (float)$page->longitude }}],
                        zoom: 16,
                        controls: ['zoomControl', 'fullscreenControl']
                    });

                    const marker = new ymaps.Placemark(
                        [{{ (float)$page->latitude }}, {{ (float)$page->longitude }}],
                        {
                            hintContent: 'Наше кафе',
                            balloonContentHeader: '<strong>CafeHub</strong>',
                            balloonContentBody: 'Наше уютное кафе ждет вас в гости!',
                            balloonContentFooter: 'Приходите!'
                        },
                        {
                            iconLayout: 'default#image',
                            iconImageHref: '{{ asset('images/logo.png') }}',
                            iconImageSize: [50, 50],
                            iconImageOffset: [-25, -50],
                            balloonShadow: false,
                            balloonLayout: "default#imageWithContent",
                            balloonContentSize: [300, 150],
                            balloonAutoPan: true,
                            hideIconOnBalloonOpen: false,
                            balloonOffset: [0, -60]
                        }
                    );

                    map.geoObjects.add(marker);
                    map.controls.remove('geolocationControl');
                    map.controls.remove('searchControl');
                    map.controls.remove('trafficControl');
                    map.controls.remove('typeSelector');
                    map.controls.remove('rulerControl');
                    document.getElementById('map-loader').style.display = 'none';
                });
            };

            function loadYandexMapsAPI() {
                const script = document.createElement('script');
                script.src = `https://api-maps.yandex.ru/2.1/?apikey={{ env('YANDEX_MAPS_API_KEY') }}&lang=ru_RU&onload=initYandexMap`;
                script.async = true;
                document.head.appendChild(script);
            }

            document.addEventListener('DOMContentLoaded', loadYandexMapsAPI);
        </script>
    @endif
@endpush
