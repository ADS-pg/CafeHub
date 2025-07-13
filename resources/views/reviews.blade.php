@extends('layouts.app')

@section('title', 'Отзывы о нашем кафе')

@section('content')
<div class="p-8 bg-white rounded-lg shadow sm:p-12">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-4xl font-bold tracking-tight text-center text-gray-900">Отзывы наших гостей</h1>
        
        @if($totalReviews > 0)
        {{-- БЛОК 1: Общая статистика --}}
        <div class="flex flex-col items-center mt-8 sm:flex-row sm:justify-center sm:items-center">
            <div class="flex items-center">
                <span class="text-4xl font-bold text-amber-500">{{ number_format($averageRating, 1) }}</span>
                <span class="ml-2 text-gray-500">/ 5</span>
            </div>
            <div class="flex items-center mt-2 sm:mt-0 sm:ml-4">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="w-6 h-6 {{ $i <= round($averageRating) ? 'text-amber-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                @endfor
            </div>
            <p class="mt-2 text-sm text-gray-500 sm:mt-0 sm:ml-4">На основе {{ $totalReviews }} {{ trans_choice('отзыв|отзыва|отзывов', $totalReviews) }}</p>
        </div>

        {{-- БЛОК 2: Распределение оценок --}}
        <div class="mt-8 space-y-2">
            @foreach($ratingDistribution as $rating => $data)
            <div class="flex items-center gap-x-3">
                <span class="w-4 text-sm font-medium text-gray-600">{{ $rating }}</span>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-amber-400 h-2.5 rounded-full" style="width: {{ $data['percentage'] }}%"></div>
                </div>
                <span class="w-12 text-sm text-right text-gray-500">{{ $data['count'] }}</span>
            </div>
            @endforeach
        </div>
        @endif

        {{-- БЛОК 3: Список отзывов --}}
        <div class="py-8 mt-12 border-t border-gray-200">
            <div class="space-y-10">
                @forelse ($reviews as $review)
                    <div class="flex space-x-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-12 h-12 text-xl font-bold text-white bg-indigo-500 rounded-full">
                                {{ strtoupper(substr($review->author_name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-gray-900">{{ $review->author_name }}</p>
                                <div class="flex items-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="mt-2 text-gray-700">{{ $review->comment }}</p>
                            <p class="mt-2 text-xs text-gray-500">{{ $review->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-12 text-center text-gray-500">Отзывов пока нет. Будьте первым!</p>
                @endforelse
            </div>
            
            <div class="mt-12">
                {{ $reviews->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection
