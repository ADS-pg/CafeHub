@extends('layouts.app')

@section('title', $page->title)

@section('content')
    <div class="p-8 prose bg-white rounded-lg shadow lg:prose-xl">
        <h1>{{ $page->title }}</h1>
        {{-- Использование {!! !!} позволяет рендерить HTML из базы данных (например, из WYSIWYG-редактора) --}}
        {!! $page->content !!}
    </div>
@endsection
