@csrf
<div class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Заголовок</label>
        <div class="mt-2">
            <input type="text" name="title" id="title" value="{{ old('title', $page->title ?? '') }}" required
                   @class([
                       'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                       'ring-gray-300' => !$errors->has('title'),
                       'ring-red-500' => $errors->has('title'),
                   ])>
        </div>
        @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium leading-6 text-gray-900">Slug (URL)</label>
        <div class="mt-2">
            <input type="text" name="slug" id="slug" value="{{ old('slug', $page->slug ?? '') }}" required
                   @class([
                       'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                       'ring-gray-300' => !$errors->has('slug'),
                       'ring-red-500' => $errors->has('slug'),
                   ])>
        </div>
        @error('slug')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="content" class="block text-sm font-medium leading-6 text-gray-900">Содержимое</label>
        <div class="mt-2">
            <input id="content" type="hidden" name="content" value="{{ old('content', $page->content ?? '') }}">
            <trix-editor input="content" class="trix-content block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600"></trix-editor>
        </div>
        @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>

<div class="grid grid-cols-1 mt-6 gap-x-6 gap-y-8 sm:grid-cols-6">
    <div class="sm:col-span-3">
        <label for="latitude" class="block text-sm font-medium leading-6 text-gray-900">Широта (Latitude)</label>
        <div class="mt-2">

            <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $page->latitude ?? '') }}"
                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
        </div>
        @error('latitude')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-3">
        <label for="longitude" class="block text-sm font-medium leading-6 text-gray-900">Долгота (Longitude)</label>
        <div class="mt-2">

            <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $page->longitude ?? '') }}"
                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
        </div>
        @error('longitude')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>
<p class="mt-2 text-xs text-gray-500">Координаты можно узнать, найдя место на Яндекс.Картах, кликнув правой кнопкой мыши и выбрав "Что здесь?".</p>

<div class="flex items-center justify-end mt-6 gap-x-6">
    <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Отмена</a>
    <button type="submit" class="px-3 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        {{ isset($page) ? 'Обновить' : 'Создать' }}
    </button>
</div>
