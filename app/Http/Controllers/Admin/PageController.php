<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    protected array $systemPages = ['home', 'about', 'contact'];

    public function index(): View
    {
        $pages = Page::whereNotIn('slug', $this->systemPages)->latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        return view('admin.pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', 'unique:pages,slug', Rule::notIn($this->systemPages)],
            'content' => 'required|json',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        // Обработка и добавление данных слайдов
        $validated['meta'] = $this->processSlides($request);

        Page::create($validated);

        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно создана.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function editHome(): View
    {
        $page = Page::firstWhere('slug', 'home');
        if (!$page) { abort(404, 'Страница "Главная" не найдена. Запустите PageSeeder.'); }
        return view('admin.pages.edit', compact('page'));
    }

    public function editAbout(): View
    {
        $page = Page::firstWhere('slug', 'about');
        if (!$page) { abort(404, 'Страница "О нас" не найдена. Запустите PageSeeder.'); }
        return view('admin.pages.edit', compact('page'));
    }

    public function editContact(): View
    {
        $page = Page::firstWhere('slug', 'contact');
        if (!$page) { abort(404, 'Страница "Контакты" не найдена. Запустите PageSeeder.'); }
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages')->ignore($page->id)],
            'content' => 'required|json',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);
        
        // Получаем текущих слайдов для сравнения изображений
        $existingSlides = $page->meta['slides'] ?? [];

        // Обработка и добавление данные слайдов
        $validated['meta'] = $this->processSlides($request, $existingSlides);

        $page->update($validated);

        return redirect()->back()->with('status', 'Страница успешно обновлена.');
    }

    /**
     * Обрабатывает загрузку слайдов, валидацию и удаление старых изображений.
     */
    private function processSlides(Request $request, array $existingSlides = []): array
    {
        // Валидация данных слайдов
        $request->validate([
            'meta.slides' => 'nullable|array',
            'meta.slides.*.title' => 'required_with:meta.slides|string|max:255',
            'meta.slides.*.text' => 'nullable|string',
            'meta.slides.*.button_text' => 'nullable|string',
            'meta.slides.*.button_url' => 'nullable|string',
            'meta.slides.*.image' => 'nullable|image|max:2048',
        ]);

        if (!$request->has('meta.slides')) {
            // Если слайдов нет в запросе, удаление старых изображений и возврат пустого массива
            $oldImagePaths = collect($existingSlides)->pluck('image_path')->filter();
            Storage::disk('public')->delete($oldImagePaths->all());
            return ['slides' => []];
        }

        $newSlidesData = [];
        $newImagePaths = []; // Получение путей к новым и сохраненным изображениям
        $submittedSlides = $request->input('meta.slides', []);

        foreach ($submittedSlides as $index => $slideData) {
            $imagePath = $slideData['image_path'] ?? null;

            // Если загружен новый файл для слайда
            if ($request->hasFile("meta.slides.{$index}.image")) {
                // Удаление старого файла, если он был
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
                // Сохранение нового файла и обновление пути
                $imagePath = $request->file("meta.slides.{$index}.image")->store('carousel', 'public');
            }

            if ($imagePath) {
                $newImagePaths[] = $imagePath;
            }

            // Сборка итоговых данных для слайда
            $newSlidesData[] = [
                'image_path'  => $imagePath,
                'title'       => $slideData['title'],
                'text'        => $slideData['text'],
                'button_text' => $slideData['button_text'],
                'button_url'  => $slideData['button_url'],
            ];
        }

        // Определение изображений которых больше нет в слайдере, их удаление
        $oldImagePaths = collect($existingSlides)->pluck('image_path')->filter();
        $imagesToDelete = $oldImagePaths->diff($newImagePaths);
        Storage::disk('public')->delete($imagesToDelete->all());

        return ['slides' => $newSlidesData];
    }


    public function destroy(Page $page): RedirectResponse
    {
        // Перед удалением страницы, удаляются связанные изображения слайдера
        if (isset($page->meta['slides'])) {
            $imagePaths = collect($page->meta['slides'])->pluck('image_path')->filter();
            Storage::disk('public')->delete($imagePaths->all());
        }

        $page->delete();
        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно удалена.');
    }

    public function uploadImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => 0, 'error' => $validator->errors()->first('image')]);
        }

        $path = $request->file('image')->store('editor_images', 'public');

        return response()->json([
            'success' => 1,
            'file' => ['url' => Storage::url($path)]
        ]);
    }
}