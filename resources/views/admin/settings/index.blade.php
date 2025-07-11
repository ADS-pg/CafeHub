@extends('layouts.admin')

@section('title', 'Глобальные настройки сайта')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-8 divide-y divide-gray-200">
            {{-- Секция с логотипом и телефоном --}}
            <div class="pt-8">
                <div><h3 class="text-lg font-medium leading-6 text-gray-900">Основные настройки</h3></div>
                <div class="mt-6">
                    <label for="logo_path" class="block text-sm font-medium text-gray-700">Логотип сайта</label>
                    <input type="file" name="logo_path" id="logo_path" class="block w-full mt-1 text-sm ...">
                    @if(isset($settings['logo_path']))
                        <img src="{{ Storage::url($settings['logo_path']) }}" alt="Текущий логотип" class="h-12 mt-4 ...">
                    @endif
                </div>
                <div class="mt-6">
                    <label for="phone_number" class="block text-sm font-medium text-gray-700">Номер телефона</label>
                    <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $settings['phone_number'] ?? '') }}" 
                           class="block w-full max-w-xs mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div class="mt-6">
                    <label for="contact_form_email" class="block text-sm font-medium text-gray-700">Email для получения сообщений из обратной формы</label>
                    <input type="email" name="contact_form_email" id="contact_form_email" value="{{ old('contact_form_email', $settings['contact_form_email'] ?? '') }}" class="block w-full max-w-xs mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div> 
                
                <div class="mt-6">
                    <label for="yandex_organization_id" class="block text-sm font-medium text-gray-700">ID организации на Яндекс.Картах</label>
                    <input type="text" name="yandex_organization_id" id="yandex_organization_id" value="{{ old('yandex_organization_id', $settings['yandex_organization_id'] ?? '') }}" class="block w-full max-w-md mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <p class="mt-2 text-xs text-gray-500">Найдите вашу организацию на Яндекс.Картах и скопируйте номер из URL-адреса.</p>
                </div>
            </div>

            <div 
                class="pt-8"
                x-data='{ 
                    links: @json(json_decode(old('social_links', $settings['social_links'] ?? '[]'))),
                    addLink() { this.links.push({ name: "vk", url: "" }); },
                    removeLink(index) { this.links.splice(index, 1); }
                }'
            >
                <div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Ссылки на социальные сети</h3>
                    <p class="mt-1 text-sm text-gray-500">Добавляйте и редактируйте ссылки на социальные сети.</p>
                </div>

                {{-- Скрытое поле, которое будет отправлять на сервер весь массив ссылок в виде JSON --}}
                <input type="hidden" name="social_links" :value="JSON.stringify(links)">
                
                {{-- Цикл для отображения полей ввода --}}
                <div class="mt-4 space-y-4">
                    <template x-for="(link, index) in links" :key="index">
                        <div class="flex items-end p-4 space-x-4 border rounded-md">
                            {{-- Выбор иконки --}}
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700">Соцсеть</label>
                                <select x-model="link.name" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm ...">
                                    <option value="vk">ВКонтакте</option>
                                    <option value="telegram">Телеграм</option>
                                    <option value="youtube">YouTube</option>
                                    <option value="instagram">Instagram</option>
                                </select>
                            </div>
                            {{-- Поле для URL --}}
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700">URL-адрес</label>
                                <input type="url" x-model="link.url" placeholder="https://..." class="block w-full mt-1 border-gray-300 rounded-md shadow-sm ...">
                            </div>
                            {{-- Кнопка удаления --}}
                            <button @click="removeLink(index)" type="button" class="p-2 text-gray-400 bg-gray-100 rounded-md hover:text-red-600 hover:bg-red-50">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Кнопки добавления новой ссылки и сохранения--}}
                <div class="flex justify-between">
                    <button @click="addLink()" type="button" class="inline-flex items-center px-4 py-2 mt-4 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Добавить ссылку
                    </button>

                    <button type="submit" class="inline-flex items-center px-4 py-2 mt-4 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Сохранить
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection

    
    