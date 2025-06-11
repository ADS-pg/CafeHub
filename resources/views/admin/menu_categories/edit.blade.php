@extends('layouts.admin')

@section('title', 'Редактирование категории: ' . $category->name)

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <form action="{{ route('admin.menu-categories.update', $category) }}" method="POST">
        @method('PUT')
        @include('admin.menu_categories._form')
    </form>
</div>
@endsection