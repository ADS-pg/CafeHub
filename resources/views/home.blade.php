@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="p-8 bg-white rounded-lg shadow">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">Добро пожаловать в наш ресторан!</h1>
        <p class="mt-6 text-lg leading-8 text-gray-600">
            Насладитесь лучшими блюдами, приготовленными с любовью нашими шеф-поварами. Посмотрите наше <a href="{{ route('menu') }}" class="font-semibold text-indigo-600">меню</a>.
        </p>
    </div>
@endsection
