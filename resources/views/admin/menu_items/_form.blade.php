@csrf
<div class="space-y-6">
    {{-- Категория --}}
    <div>
        <label for="menu_category_id" class="block text-sm font-medium leading-6 text-gray-900">Категория</label>
        <div class="mt-2">
            <select id="menu_category_id" name="menu_category_id" required        
            @class([
                'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                'ring-gray-300' => !$errors->has('name'),
                'ring-red-500' => $errors->has('name'),
            ])>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('menu_category_id', $item->menu_category_id ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('menu_category_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Название --}}
    <div>
        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Название блюда</label>
        <div class="mt-2">
            <input type="text" name="name" id="name" value="{{ old('name', $item->name ?? '') }}" required
                          @class([
                                'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                'ring-gray-300' => !$errors->has('name'),
                                'ring-red-500' => $errors->has('name'),
                            ])>
        </div>
        @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Описание --}}
    <div>
        <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Описание</label>
        <div class="mt-2">
            <textarea id="description" name="description" rows="3"
                             @class([
                                    'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                    'ring-gray-300' => !$errors->has('name'),
                                    'ring-red-500' => $errors->has('name'),
                                ])>
       {{ old('description', $item->description ?? '') }}</textarea>
        </div>
         @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Цена --}}
    <div>
        <label for="price" class="block text-sm font-medium leading-6 text-gray-900">Цена</label>
        <div class="relative mt-2 rounded-md shadow-sm">
             <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $item->price ?? '') }}" required
                          @class([
                                'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                'ring-gray-300' => !$errors->has('name'),
                                'ring-red-500' => $errors->has('name'),
                            ])>
            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                <span class="text-gray-500 sm:text-sm" id="price-currency">₽</span>
            </div>
        </div>
        @error('price')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Изображение --}}
    <div>
        <label for="image" class="block text-sm font-medium leading-6 text-gray-900">Изображение</label>
        <div class="mt-2">
            <input type="file" name="image" id="image" accept="image/*"
                          @class([
                                'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                                'ring-gray-300' => !$errors->has('name'),
                                'ring-red-500' => $errors->has('name'),
                            ])>
        </div>
        @error('image')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror

        @if(isset($item) && $item->image_path)
            <div class="mt-4">
                <p class="text-sm text-gray-500">Текущее изображение:</p>
                <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->name }}" class="object-cover w-32 h-32 mt-2 rounded-md">
            </div>
        @endif
    </div>

    {{-- Вегетарианское --}}
    <div class="relative flex items-start">
        <div class="flex items-center h-6">
            <input id="is_vegetarian" name="is_vegetarian" type="checkbox" value="1"
                   {{ old('is_vegetarian', $item->is_vegetarian ?? false) ? 'checked' : '' }}
                   class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-600">
        </div>
        <div class="ml-3 text-sm leading-6">
            <label for="is_vegetarian" class="font-medium text-gray-900">Вегетарианское блюдо</label>
        </div>
    </div>

    {{-- Опубликовать --}}
    <div class="relative flex items-start mb-4"> 
        <div class="flex items-center h-6">
            <input id="is_published" name="is_published" type="checkbox" value="1"
                {{ old('is_published', $item->is_published ?? true) ? 'checked' : '' }}
                class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-600">
        </div>
        <div class="ml-3 text-sm leading-6">
            <label for="is_published" class="font-medium text-gray-900">Опубликовать</label>
        </div>
    </div>
    
</div>

<div class="flex items-center justify-end mt-6 gap-x-6">
    <a href="{{ route('admin.menu-items.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Отмена</a>
    <button type="submit" class="px-3 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        {{ isset($item) ? 'Обновить' : 'Создать' }}
    </button>
</div>
