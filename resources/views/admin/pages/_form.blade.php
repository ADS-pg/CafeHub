@csrf
<div class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Заголовок</label>
        <div class="mt-2">
            <input type="text" name="title" id="title" value="{{ old('title', $page->title ?? '') }}" required
                          @class([
                                'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                'ring-gray-300' => !$errors->has('name'),
                                'ring-red-500' => $errors->has('name'),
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
                                'ring-gray-300' => !$errors->has('name'),
                                'ring-red-500' => $errors->has('name'),
                            ])>
        </div>
        @error('slug')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="content" class="block text-sm font-medium leading-6 text-gray-900">Содержимое</label>
        <div class="mt-2">
            <textarea id="content" name="content" rows="10"
                             @class([
                                    'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                    'ring-gray-300' => !$errors->has('name'),
                                    'ring-red-500' => $errors->has('name'),
                                ])>
       {{ old('content', $page->content ?? '') }}</textarea>
        </div>
         @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>

<div class="flex items-center justify-end mt-6 gap-x-6">
    <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Отмена</a>
    <button type="submit" class="px-3 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        {{ isset($page) ? 'Обновить' : 'Создать' }}
    </button>
</div>
