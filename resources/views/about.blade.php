@extends('layouts.app')

@section('title', $page->title)

@section('content')
<div class="p-8 bg-white rounded-lg shadow">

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
            <div class="prose prose-lg text-gray-600 max-w-none">
                {!! $page->content !!}
            </div>
        </div>
    </div>

    @if($page->latitude && $page->longitude)
        <div class="mt-24">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Мы на карте</h2>
            </div>
            <div id="map-container" class="relative mt-8 rounded-lg shadow-md" style="width: 100%; height: 450px">
                <div id="map-loader" class="absolute inset-0 z-10 flex items-center justify-center bg-gray-100 rounded-lg">
                    <div class="text-center">
                        <div class="w-12 h-12 mx-auto border-t-2 border-b-2 border-blue-500 rounded-full animate-spin"></div>
                        <p class="mt-4 text-gray-600">Загрузка карты...</p>
                    </div>
                </div>
                <div id="map" class="absolute inset-0 z-20 rounded-lg"></div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    #map-container {
        background-color: #f3f4f6;
    }
    #map {
        background-color: transparent;
    }
    /* Стилизация лоадера под дизайн страницы */
    #map-loader {
        background-color: #f9fafb;
    }
    #map-loader .animate-spin {
        border-color: #6366f1;
        border-top-color: transparent;
    }
    #map-loader p {
        color: #4b5563;
        font-size: 1rem;
        font-weight: 500;
    }
</style>
@endpush

@push('scripts')
    @if($page->latitude && $page->longitude)
        <script>
            // Глобальная функция инициализации карты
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
                            balloonContent: '<div style="padding: 10px;"><strong>CafeHub</strong><br>Наше уютное кафе</div>'
                        },
                        {
                            preset: 'islands#blueDotIcon',
                            iconColor: '#5e60ce'
                        }
                    );

                    map.geoObjects.add(marker);

                    // Скрытие лоадера после загрузки карты
                    document.getElementById('map-loader').style.display = 'none';
                });
            };

            // Загрузка API Яндекс.Карт
            function loadYandexMapsAPI() {
                const script = document.createElement('script');
                script.src = `https://api-maps.yandex.ru/2.1/?apikey={{ env('YANDEX_MAPS_API_KEY') }}&lang=ru_RU&onload=initYandexMap`;
                script.async = true;
                document.head.appendChild(script);
            }

            // Запуск загрузки после готовности DOM
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', loadYandexMapsAPI);
            } else {
                loadYandexMapsAPI();
            }
        </script>
    @endif
@endpush