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
                    @if(isset($page) && in_array($page->slug, ['home', 'about', 'contact'])) readonly @endif
                    @class([
                        'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6',
                        'ring-gray-300' => !$errors->has('slug'),
                        'ring-red-500' => $errors->has('slug'),
                        'bg-gray-100' => isset($page) && in_array($page->slug, ['home', 'about', 'contact'])
                    ])>
            </div>
            @error('slug')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="editorjs" class="block text-sm font-medium leading-6 text-gray-900">Содержимое</label>
            <div class="mt-2">
                <input id="content_input" type="hidden" name="content" value="{{ old('content', is_array($page->content ?? null) ? json_encode($page->content) : ($page->content ?? '')) }}">
                <div id="editorjs" class="bg-white border rounded-md min-h-[300px]"></div>
            </div>
            @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    @if(isset($page) && $page->slug === 'home')
    <div 
        class="pt-8 mt-8 border-t border-gray-200"
        x-data="slidesManager()"
    >
        <div>
            <h3 class="text-lg font-medium leading-6 text-gray-900">Слайды на главной странице</h3>
            <p class="mt-1 text-sm text-gray-500">Управляйте слайдами, которые отображаются в карусели.</p>
        </div>

        <div class="mt-4 space-y-6">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="relative p-4 border-2 border-dashed rounded-md">
                    <button @click="removeSlide(index)" type="button" class="absolute p-1 text-gray-400 bg-gray-100 rounded-full top-2 right-2 hover:bg-red-100 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="space-y-4">
                            <div>
                                <label :for="'slide_title_' + index" class="block text-sm font-medium text-gray-700">Заголовок слайда</label>
                                <input type="text" :name="'meta[slides]['+index+'][title]'" :id="'slide_title_' + index" x-model="slide.title" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label :for="'slide_text_' + index" class="block text-sm font-medium text-gray-700">Текст слайда</label>
                                <textarea :name="'meta[slides]['+index+'][text]'" :id="'slide_text_' + index" x-model="slide.text" rows="3" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label :for="'slide_button_text_' + index" class="block text-sm font-medium text-gray-700">Текст кнопки</label>
                                <input type="text" :name="'meta[slides]['+index+'][button_text]'" :id="'slide_button_text_' + index" x-model="slide.button_text" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label :for="'slide_button_url_' + index" class="block text-sm font-medium text-gray-700">URL кнопки</label>
                                <input type="text" :name="'meta[slides]['+index+'][button_url]'" :id="'slide_button_url_' + index" x-model="slide.button_url" placeholder="/menu" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label :for="'slide_image_' + index" class="block text-sm font-medium text-gray-700">Изображение слайда</label>
                        <input type="file" :name="'meta[slides]['+index+'][image]'" :id="'slide_image_' + index" class="block w-full mt-1 text-sm text-gray-900 border border-gray-300 rounded-md cursor-pointer bg-gray-50 focus:outline-none">
                        <input type="hidden" :name="'meta[slides]['+index+'][image_path]'" x-model="slide.image_path">
                        <img x-show="slide.image_path" :src="'/storage/' + slide.image_path" class="h-20 mt-2 rounded">
                    </div>
                </div>
            </template>
        </div>

        <button @click="addSlide()" type="button" class="inline-flex items-center px-4 py-2 mt-4 text-sm font-medium text-white bg-indigo-600 rounded-md shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
            Добавить слайд
        </button>
    </div>
    @endif

    @if(!isset($page) || (isset($page) && !in_array($page->slug, ['home', 'contact'])))
    <div class="grid grid-cols-1 mt-6 gap-x-6 gap-y-8 sm:grid-cols-6">
        <div class="sm:col-span-3">
            <label for="latitude" class="block text-sm font-medium leading-6 text-gray-900">Широта</label>
            <div class="mt-2">
                <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $page->latitude ?? '') }}"
                       class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
            @error('latitude')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="sm:col-span-3">
            <label for="longitude" class="block text-sm font-medium leading-6 text-gray-900">Долгота</label>
            <div class="mt-2">
                <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $page->longitude ?? '') }}"
                       class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
            @error('longitude')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <p class="mt-2 text-xs text-gray-500">Координаты можно узнать, найдя место на Яндекс.Картах, кликнув правой кнопкой мыши и выбрав "Что здесь?"</p>
    @endif

    <div class="flex items-center justify-end mt-6 gap-x-6">
        <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Отмена</a>
        <button type="submit" id="submit-button" class="px-3 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            {{ isset($page) ? 'Обновить' : 'Создать' }}
        </button>
    </div>


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@2.27.0"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/header@2.7.0"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/list@1.8.0"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/paragraph@2.10.0"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/image@2.8.1"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/delimiter@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/marker@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/table@latest"></script>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('slidesManager', () => ({
            slides: @json(old('meta.slides', $page->meta['slides'] ?? [])),
            addSlide() {
                console.log('Добавление слайда');
                this.slides.push({ 
                    image_path: '', 
                    title: '', 
                    text: '', 
                    button_text: '', 
                    button_url: '' 
                });
            },
            removeSlide(index) {
                console.log('Удаление слайда с индексом:', index);
                this.slides.splice(index, 1);
            },
            init() {
                console.log('Компонент управления слайдами инициализирован с данными:', this.slides);
            }
        }));
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const contentInput = document.getElementById('content_input');
        let initialData = {};

        if (contentInput.value) {
            try {
                initialData = JSON.parse(contentInput.value);
            } catch (e) {
                console.error('Ошибка парсинга JSON для Editor.js:', e);
            }
        }

        const editor = new EditorJS({
            holder: 'editorjs',
            data: initialData,
            tools: {
                header: { class: Header, inlineToolbar: true },
                list: { class: List, inlineToolbar: true },
                paragraph: { class: Paragraph, inlineToolbar: true },
                delimiter: Delimiter,
                marker: Marker,
                table: { class: Table, inlineToolbar: true },

                //  Добавление и настройка инструмента ImageTool
                image: {
                    class: ImageTool, // Использование класса ImageTool, который загрузился из скрипта
                    config: {
                        endpoints: {
                            // Бэкенд-эндпоинт для загрузки
                            byFile: '{{ route('admin.pages.upload-image') }}', 
                        },
                        additionalRequestHeaders: {
  
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }
                }
            },
            placeholder: 'Начните вводить текст или нажмите / для выбора блока...'
        });

        const form = document.getElementById('page-form');
        const submitButton = document.getElementById('submit-button');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            submitButton.disabled = true;
            const originalButtonText = submitButton.innerHTML;
            submitButton.innerHTML = `<span class="inline-block w-4 h-4 border-2 border-white rounded-full border-t-transparent animate-spin"></span><span class="ml-2">Сохранение...</span>`;

            try {
                const outputData = await editor.save();
                contentInput.value = JSON.stringify(outputData);
                form.submit();
            } catch (error) {
                console.error('Ошибка сохранения данных Editor.js:', error);
                alert('Не удалось сохранить данные редактора. Пожалуйста, проверьте консоль.');
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;
            }
        });
    });
</script>
@endpush
