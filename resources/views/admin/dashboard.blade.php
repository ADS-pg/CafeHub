@extends('layouts.admin')

@section('title', 'Дашборд')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow">
        <p class="text-gray-700">Добро пожаловать в панель управления, {{ Auth::user()->name }}!</p>
    </div>
@endsection