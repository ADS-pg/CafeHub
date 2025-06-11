@extends('layouts.app')

@section('title', 'Свяжитесь с нами')

@section('content')
<div class="px-6 py-12 bg-white rounded-lg shadow isolate sm:py-16 lg:px-8">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Форма обратной связи</h2>
        <p class="mt-2 text-lg leading-8 text-gray-600">Мы будем рады ответить на ваши вопросы.</p>
    </div>

    @if(session('success'))
        <div class="relative px-4 py-3 mt-4 text-green-700 bg-green-100 border border-green-400 rounded" role="alert">
            <strong class="font-bold">Успех!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="max-w-xl mx-auto mt-10">
        @csrf
        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Ваше имя</label>
                <div class="mt-2.5">
                    <input type="text" name="name" id="name" autocomplete="name" value="{{ old('name') }}"
                                  @class([
                                        'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                        'ring-gray-300' => !$errors->has('name'),
                                        'ring-red-500' => $errors->has('name'),
                                    ])>
                </div>
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="contact_info" class="block text-sm font-semibold leading-6 text-gray-900">Email или телефон</label>
                <div class="mt-2.5">
                    <input type="text" name="contact_info" id="contact_info" autocomplete="email" value="{{ old('contact_info') }}"
                                  @class([
                                        'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                        'ring-gray-300' => !$errors->has('name'),
                                        'ring-red-500' => $errors->has('name'),
                                    ])>
                </div>
                 @error('contact_info')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="message" class="block text-sm font-semibold leading-6 text-gray-900">Сообщение</label>
                <div class="mt-2.5">
                    <textarea name="message" id="message" rows="4"
                                     @class([
                                            'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                            'ring-gray-300' => !$errors->has('name'),
                                            'ring-red-500' => $errors->has('name'),
                                        ])>
       {{ old('message') }}</textarea>
                </div>
                 @error('message')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="mt-10">
            <button type="submit" class="block w-full rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Отправить</button>
        </div>
    </form>
</div>
@endsection
