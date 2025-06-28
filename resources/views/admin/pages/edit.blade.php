@extends('layouts.admin')

@section('title', 'Редактирование страницы: ' . $page->title)

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <form id="page-form" action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.pages._form')
    </form>
</div>
@endsection

