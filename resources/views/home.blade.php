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

    @if(isset($page->meta['slides']) && count($page->meta['slides']) > 0)
    <div
        x-data='{
            activeSlide: 1,
            slides: @json($page->meta['slides']),
            loop() {
                this.interval = setInterval(() => {
                    this.activeSlide = this.activeSlide === this.slides.length ? 1 : this.activeSlide + 1;
                }, 5000);
            },
            stopLoop() {
                clearInterval(this.interval);
            },
            restartLoop() {
                this.loop();
            }
        }'
        x-init="loop()"
        @mouseenter="stopLoop()"
        @mouseleave="restartLoop()"
        class="relative w-full mx-auto mt-16 overflow-hidden rounded-lg shadow-lg"
    >
        <div class="flex transition-transform duration-500 ease-in-out"
            :style="{ transform: `translateX(-${(activeSlide - 1) * 100}%)` }">

            <template x-for="(slide, index) in slides" :key="index">
                <div class="relative w-full shrink-0">
                    <img :src="slide.image_path ? '/storage/' + slide.image_path : '{{ asset('images/placeholder.jpg') }}'"
                        :alt="slide.title"
                        class="object-cover w-full h-96 md:h-[500px]">

                    <div class="absolute inset-0 bg-black bg-opacity-50"></div>

                    <div class="absolute inset-0 z-10 flex flex-col items-center justify-center p-8 text-center text-white">
                        <h2 class="text-3xl font-bold md:text-5xl" x-text="slide.title"></h2>
                        <p class="max-w-xl mt-4 text-lg" x-text="slide.text"></p>
                        <template x-if="slide.button_url && slide.button_text">
                            <a :href="slide.button_url"
                            class="px-8 py-3 mt-8 font-semibold text-white uppercase transition-colors bg-indigo-600 rounded-md shadow-lg hover:bg-indigo-700"
                            x-text="slide.button_text">
                            </a>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Навигация --}}
        <div class="absolute inset-0 flex items-center justify-between px-4 pointer-events-none">
            <button @click="activeSlide = (activeSlide === 1) ? slides.length : activeSlide - 1"
                    class="p-2 text-gray-800 transition bg-white rounded-full shadow-md opacity-75 pointer-events-auto hover:opacity-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="activeSlide = activeSlide === slides.length ? 1 : activeSlide + 1"
                    class="p-2 text-gray-800 transition bg-white rounded-full shadow-md opacity-75 pointer-events-auto hover:opacity-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
        <div class="absolute bottom-0 left-0 right-0 z-20 flex justify-center p-4 space-x-3">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index + 1"
                        class="w-3 h-3 transition rounded-full shadow-md"
                        :class="{'bg-white scale-125': activeSlide === index + 1, 'bg-white/50': activeSlide !== index + 1}"></button>
            </template>
        </div>
    </div>
    @endif


@endsection