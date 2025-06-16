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
        {{-- Левая колонка --}}
        <div class="flex items-start">
            <img class="object-cover w-full rounded-xl aspect-square" 
                 src="{{ asset('images/about-us-photo.jpg') }}" 
                 alt="Интерьер кафе CafeHub">
        </div>

        {{-- Правая колонка --}}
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
            <div id="map" class="mt-8 rounded-lg shadow-md" style="width: 100%; height: 450px"></div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
    @if($page->latitude && $page->longitude)
        <script src="https://api-maps.yandex.ru/2.1/?apikey={{ env('YANDEX_MAPS_API_KEY') }}&lang=ru_RU" type="text/javascript"></script>
        <script type="text/javascript">
            ymaps.ready(init);
            function init(){
                var myMap = new ymaps.Map("map", {
                    center: [{{ $page->latitude }}, {{ $page->longitude }}],
                    zoom: 16,
                    controls: ['zoomControl', 'fullscreenControl']
                });
                var myPlacemark = new ymaps.Placemark([{{ $page->latitude }}, {{ $page->longitude }}], {
                    hintContent: 'Наше кафе здесь!',
                    balloonContent: '<strong>CafeHub</strong><br>Ждем вас в гости!'
                });
                myMap.geoObjects.add(myPlacemark);
            }
        </script>
    @endif
@endpush
