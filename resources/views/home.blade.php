@extends('layouts.app')

@section('title', $page->title)

@section('content')

    <div class="mx-auto prose prose-lg text-center max-w-none prose-img:rounded-xl prose-img:shadow-md">
        @if(isset($page->content['blocks']) && is_array($page->content['blocks']))
            @foreach($page->content['blocks'] as $block)
                @if(isset($block['type']) && view()->exists('blocks.' . $block['type']))
                    @include('blocks.' . $block['type'], ['data' => (object)$block['data']])
                @endif
            @endforeach
        @endif
    </div>

    <div 
        x-data="{ 
            activeSlide: 1, 
            slides: [
                { id: 1 },
                { id: 2 },
                { id: 3 }
            ],
            loop() {
                setInterval(() => { 
                    this.activeSlide = this.activeSlide === this.slides.length ? 1 : this.activeSlide + 1 
                }, 5000);
            }
        }"
        x-init="loop()"
        class="relative w-full mx-auto overflow-hidden rounded-lg shadow-lg"
    >
        {{-- Контейнер для слайдов --}}
        <div class="flex transition-transform duration-500 ease-in-out" 
             :style="{ transform: `translateX(-${(activeSlide - 1) * 100}%)` }">

            {{-- СЛАЙД 1: ИНТЕРЬЕР --}}
            <div class="relative w-full shrink-0">
                <img src="{{ asset('images/interior.jpg') }}" 
                     alt="Интерьер нашего кафе" 
                     class="object-cover w-full h-96 md:h-[500px]">
                
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>

                <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center text-white">
                    <h2 class="text-3xl font-bold md:text-5xl">Уютная атмосфера</h2>
                    <p class="max-w-xl mt-4 text-lg">Проведите незабываемый вечер в нашем стильном интерьере.</p>
                    <a href="#" class="px-8 py-3 mt-8 font-semibold text-white uppercase transition-colors bg-indigo-600 rounded-md shadow-lg hover:bg-indigo-700">
                        Забронировать столик
                    </a>
                </div>
            </div>

            {{-- СЛАЙД 2: БЛЮДА --}}
            <div class="relative w-full shrink-0">
                <img src="{{ asset('images/dishes.jpg') }}" 
                     alt="Блюда нашего кафе" 
                     class="object-cover w-full h-96 md:h-[500px]">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center text-white">
                    <h2 class="text-3xl font-bold md:text-5xl">Гастрономическое удовольствие</h2>
                    <p class="max-w-xl mt-4 text-lg">Наши повара приготовят для вас настоящие шедевры.</p>
                    <a href="{{ route('menu') }}" class="px-8 py-3 mt-8 font-semibold text-white uppercase transition-colors rounded-md shadow-lg bg-amber-600 hover:bg-amber-700">
                        Заказать доставку
                    </a>
                </div>
            </div>

            {{-- СЛАЙД 3: ПЕРСОНАЛ --}}
            <div class="relative w-full shrink-0">
                <img src="{{ asset('images/staff.jpg') }}" 
                     alt="Персонал нашего кафе" 
                     class="object-cover w-full h-96 md:h-[500px]">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center text-white">
                    <h2 class="text-3xl font-bold md:text-5xl">Наша дружная команда</h2>
                    <p class="max-w-xl mt-4 text-lg">Мы работаем для вас каждый день с улыбкой!</p>
                    <a href="{{ route('contact.form') }}" class="px-8 py-3 mt-8 font-semibold text-white uppercase transition-colors bg-teal-600 rounded-md shadow-lg hover:bg-teal-700">
                        Оставить отзыв
                    </a>
                </div>
            </div>
        </div>

        {{-- Навигация: Стрелки "Вперед" / "Назад" --}}
        <div class="absolute inset-0 flex items-center justify-between px-4">
            <button 
                @click="activeSlide = activeSlide === 1 ? slides.length : activeSlide - 1"
                class="p-2 text-white bg-black bg-opacity-50 rounded-full hover:bg-opacity-75 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button 
                @click="activeSlide = activeSlide === slides.length ? 1 : activeSlide + 1"
                class="p-2 text-white bg-black bg-opacity-50 rounded-full hover:bg-opacity-75 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>

        {{-- Навигация: Точки внизу --}}
        <div class="absolute bottom-0 left-0 right-0 flex justify-center p-4 space-x-2">
            <template x-for="slide in slides" :key="slide.id">
                <button 
                    @click="activeSlide = slide.id"
                    class="w-3 h-3 rounded-full"
                    :class="{'bg-white': activeSlide === slide.id, 'bg-white/50': activeSlide !== slide.id}"
                ></button>
            </template>
        </div>
    </div>

@endsection