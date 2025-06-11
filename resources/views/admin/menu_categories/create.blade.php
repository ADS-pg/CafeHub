@extends('layouts.admin')

@section('title', 'Создание категории меню')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <form action="{{ route('admin.menu-categories.store') }}" method="POST">
        @include('admin.menu_categories._form', ['category' => null])
    </form>
</div>
@endsection