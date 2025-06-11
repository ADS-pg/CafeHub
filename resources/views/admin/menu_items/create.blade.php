@extends('layouts.admin')

@section('title', 'Добавление блюда')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    {{-- ВАЖНО: enctype="multipart/form-data" для загрузки файлов --}}
    <form action="{{ route('admin.menu-items.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.menu_items._form', ['item' => null])
    </form>
</div>
@endsection