@extends('layouts.admin')

@section('title', 'Создание страницы')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <form id="page-form" action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.pages._form', ['page' => null])
    </form>
</div>
@endsection
