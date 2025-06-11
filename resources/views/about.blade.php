@extends('layouts.app')

@section('title', $page->title)

@section('content')
    <div class="p-8 prose bg-white rounded-lg shadow lg:prose-xl">
        <h1>{{ $page->title }}</h1>
        {!! $page->content !!}
    </div>
@endsection
