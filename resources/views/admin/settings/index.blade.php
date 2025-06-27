@extends('layouts.admin')

@section('title', 'Глобальные настройки сайта')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-8">
            {{-- Логотип --}}
            <div>
                <label for="logo_path" class="block text-sm font-medium leading-6 text-gray-900">Логотип сайта</label>
                <input type="file" name="logo_path" id="logo_path" class="mt-2">
                @if(isset($settings['logo_path']))
                    <img src="{{ Storage::url($settings['logo_path']) }}" alt="Текущий логотип" class="h-16 mt-4">
                @endif
            </div>

            {{-- Телефон --}}
            <div>
                <label for="phone_number" class="block text-sm font-medium leading-6 text-gray-900">Номер телефона в футере</label>
                <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $settings['phone_number'] ?? '') }}" class="block w-full max-w-xs mt-2 ...">
            </div>

            {{-- Ссылки на соцсети --}}
            <div>
                <label for="vk_link" class="block text-sm font-medium leading-6 text-gray-900">Ссылка на ВКонтакте</label>
                <input type="url" name="vk_link" id="vk_link" value="{{ old('vk_link', $settings['vk_link'] ?? '#') }}" class="block w-full max-w-xs mt-2 ...">
            </div>
            <div>
                <label for="telegram_link" class="block text-sm font-medium leading-6 text-gray-900">Ссылка на Телеграм</label>
                <input type="url" name="telegram_link" id="telegram_link" value="{{ old('telegram_link', $settings['telegram_link'] ?? '#') }}" class="block w-full max-w-xs mt-2 ...">
            </div>
        </div>

        <div class="pt-5 mt-6 border-t border-gray-200">
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md shadow-sm ...">Сохранить настройки</button>
            </div>
        </div>
    </form>
</div>
@endsection
