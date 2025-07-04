@extends('layouts.admin')

@section('title', 'Дашборд')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow">
        <p class="text-gray-700">Добро пожаловать в панель управления, {{ Auth::user()->name }}!</p>
    </div>

    <div class="p-6 mt-6 bg-white rounded-lg shadow">
        <h2 class="text-lg font-medium text-gray-900">Редактирование системных страниц</h2>
        
        <div class="flex flex-wrap items-center gap-4 mt-12">
            <a href="{{ route('admin.pages.edit-home') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                Редактировать главную страницу
            </a>          
            <a href="{{ route('admin.pages.edit-about') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                Редактировать страницу "О нас"
            </a>
            <a href="{{ route('admin.pages.edit-contact') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                Редактировать страницу "Контакты"
            </a>
        </div>
    </div>
@endsection