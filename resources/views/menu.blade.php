@extends('layouts.app')

@section('title', 'Наше Меню')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="max-w-2xl px-4 py-12 mx-auto sm:px-6 sm:py-16 lg:max-w-7xl lg:px-8">
            <h1 class="mb-12 text-3xl font-bold tracking-tight text-center text-gray-900">Меню</h1>

            @forelse($categories as $category)
                <div class="mb-16">

                    <h2 class="pb-3 mb-8 text-2xl font-bold text-center text-gray-900 border-b-2 border-gray-200">{{ $category->name }}</h2>
                    
                    @if($category->description)
                        <p class="mx-auto mb-8 text-center text-gray-600 max-w-prose">{{ $category->description }}</p>
                    @endif

                    <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse($category->items as $item)
                            <div class="group">
                                
                                <div class="w-full overflow-hidden bg-gray-200 rounded-lg aspect-square">
                                    @if($item->image_path)
                                        <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->name }}" class="object-cover object-center w-full h-full transition-opacity duration-300 group-hover:opacity-75">
                                    @else
                                        {{-- Placeholder --}}
                                        <div class="flex items-center justify-center w-full h-full bg-gray-100">
                                            <svg class="w-16 h-16 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-4">
                                    <div class="flex justify-between">
                                        <h3 class="font-medium text-gray-900 text-md">
                                            {{ $item->name }}
                                        </h3>
                                        <p class="font-medium text-gray-900 text-md whitespace-nowrap">
                                            {{ number_format($item->price, 2, ',', ' ') }} ₽
                                        </p>
                                    </div>

                                    <p class="mt-1 text-sm text-justify text-gray-500">
                                        {{ $item->description }}
                                    </p>
                                    
                                    @if($item->is_vegetarian)
                                        <div class="mt-2">
                                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-700 rounded-md bg-green-50 ring-1 ring-inset ring-green-600/20">
                                                Вегетарианское
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                             <p class="text-gray-500 col-span-full">В этой категории пока нет блюд.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Меню в данный момент пустое.</p>
            @endforelse
        </div>
    </div>
@endsection
