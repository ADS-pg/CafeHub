@extends('layouts.app')

@section('title', 'Свяжитесь с нами')

@section('content')
<div class="px-6 py-12 bg-white rounded-lg shadow isolate sm:py-16 lg:px-8">
    
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Присоединяйтесь к нам</h2>
        <p class="mt-2 text-lg leading-8 text-gray-600">Следите за нашими новостями и акциями в социальных сетях.</p>
        <div class="flex items-center justify-center mt-8 gap-x-6">
            {{-- Ссылка на ВКонтакте --}}
            <a href="#" class="text-gray-400 hover:text-gray-500">
                <span class="sr-only">ВКонтакте</span>
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12Z" clip-rule="evenodd" />
                </svg>
            </a>
            {{-- Ссылка на Телеграмм --}}
            <a href="#" class="text-gray-400 hover:text-gray-500">
                <span class="sr-only">Телеграмм</span>
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M11.944 0C5.356 0 0 5.356 0 11.944s5.356 11.944 11.944 11.944 11.944-5.356 11.944-11.944S18.532 0 11.944 0Zm5.626 8.257-1.435 6.742c-.158.74-.56 1.033-1.18.642l-2.227-1.632-1.082 1.042c-.12.12-.225.224-.459.224l.166-2.285 4.21-3.824c.188-.168-.03-.26-.28-.094l-5.18 3.25-2.21-.688c-.76-.234-1.038-.888.24-1.313l10.426-4.045c.63-.24 1.15.145.964.91Z" />
                </svg>
            </a>
            {{-- Ссылка на WhatsApp --}}
            <a href="#" class="text-gray-400 hover:text-gray-500">
                <span class="sr-only">WhatsApp</span>
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.01,2.003C6.486,2.003,2,6.489,2,12.014c0,1.754,0.459,3.414,1.281,4.861L2,22.001l5.328-1.261 c1.401,0.752,2.998,1.173,4.682,1.173c5.525,0,10.002-4.486,10.002-10.004S17.535,2.003,12.01,2.003z M12.01,21.18 c-1.55,0-3.048-0.42-4.363-1.18l-0.311-0.185l-3.238,0.765l0.78-3.178l-0.203-0.323c-0.824-1.332-1.272-2.87-1.272-4.475 c0-4.961,4.044-9.006,9.006-9.006c4.96,0,9.004,4.045,9.004,9.006C21.014,17.135,16.97,21.18,12.01,21.18z M17.294,14.243 c-0.273-0.137-1.618-0.797-1.869-0.888c-0.253-0.091-0.437-0.137-0.623,0.136s-0.706,0.888-0.867,1.065 c-0.16,0.176-0.32,0.198-0.593,0.061c-0.273-0.137-1.154-0.425-2.199-1.357c-0.812-0.727-1.358-1.623-1.518-1.89 c-0.16-0.269-0.018-0.413,0.119-0.549c0.122-0.121,0.273-0.317,0.41-0.478c0.137-0.16,0.182-0.272,0.273-0.457 c0.091-0.184,0.045-0.344-0.023-0.479c-0.068-0.136-0.623-1.5-0.854-2.056c-0.228-0.556-0.46-0.48-0.623-0.48 c-0.158,0-0.344,0-0.529,0s-0.484,0.068-0.735,0.344c-0.252,0.272-0.962,0.938-0.962,2.281s0.985,2.646,1.122,2.823 c0.136,0.177,1.95,2.986,4.733,4.185c0.66,0.289,1.17,0.463,1.57,0.593c0.686,0.223,1.31,0.193,1.79,0.115 c0.529-0.084,1.618-0.66,1.841-1.295c0.222-0.635,0.222-1.179,0.158-1.295C17.778,14.441,17.568,14.38,17.294,14.243z" />
                </svg>
            </a>
        </div>
    </div>
    
    <div class="max-w-2xl pt-16 mx-auto mt-16 text-center border-t border-gray-200">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Форма обратной связи</h2>
        <p class="mt-2 text-lg leading-8 text-gray-600">Остались вопросы? Напишите нам!</p>
    </div>

    @if(session('success'))
        <div class="relative max-w-xl px-4 py-3 mx-auto mt-4 text-green-700 bg-green-100 border border-green-400 rounded" role="alert">
            <strong class="font-bold">Успех!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="max-w-xl mx-auto mt-16">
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
                               'ring-gray-300' => !$errors->has('contact_info'),
                               'ring-red-500' => $errors->has('contact_info'),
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
                                  'ring-gray-300' => !$errors->has('message'),
                                  'ring-red-500' => $errors->has('message'),
                              ])>{{ old('message') }}</textarea>
                </div>
                 @error('message')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="flex justify-center mt-10">
            <button type="submit" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Отправить</button>
        </div>
    </form>
</div>
@endsection