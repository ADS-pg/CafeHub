@extends('layouts.admin')

@section('title', 'Редактирование блюда: ' . $item->name)

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
     {{-- ВАЖНО: enctype="multipart/form-data" для загрузки файлов --}}
    <form action="{{ route('admin.menu-items.update', $item) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.menu_items._form')
    </form>
</div>
@endsection