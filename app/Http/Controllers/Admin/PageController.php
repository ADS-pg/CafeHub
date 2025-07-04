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
            'meta.slides' => 'nullable|array',
            'meta.slides.*.title' => 'required|string|max:255',
            'meta.slides.*.text' => 'nullable|string',
            'meta.slides.*.button_text' => 'nullable|string',
            'meta.slides.*.button_url' => 'nullable|string',
            'meta.slides.*.image' => 'nullable|image|max:2048',
        ]);

        // Получение старых слайдов из БД
        $oldSlides = $page->meta['slides'] ?? [];
        $oldImagePaths = collect($oldSlides)->pluck('image_path')->filter()->all();
        
        // Получение новых слайдов из формы
        $newSlides = $request->input('meta.slides', []);
        
        // Получение новых путей к изображениям из отправленной формы
        $newImagePaths = collect($newSlides)->pluck('image_path')->filter()->all();

        // Определение ненужных файлов
        $imagesToDelete = array_diff($oldImagePaths, $newImagePaths);

        // Удаление ненужных файлов
        if (!empty($imagesToDelete)) {
            Storage::disk('public')->delete($imagesToDelete);
        }
        // Обработка слайдов
        if (isset($validated['meta']['slides']) && !empty($newSlides)) {
            $slidesData = [];
            foreach ($newSlides as $index => $slideData) {
                $imagePath = $slideData['image_path'] ?? null;

                // Проверка загруженного изображения
                if ($request->hasFile("meta.slides.{$index}.image")) {
                    // Удаление старого изображения при его наличии
                    if ($imagePath && in_array($imagePath, $oldImagePaths)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $imagePath = $request->file("meta.slides.{$index}.image")->store('carousel', 'public');
                } elseif (isset($oldSlides[$index]['image_path'])) {
                    // Если новое изображение не загружено - сохраняем старый путь
                    $imagePath = $oldSlides[$index]['image_path'];
                }

                $slidesData[] = [
                    'image_path' => $imagePath,
                    'title' => $slideData['title'],
                    'text' => $slideData['text'] ?? '',
                    'button_text' => $slideData['button_text'] ?? '',
                    'button_url' => $slideData['button_url'] ?? '',
                ];
            }
            $validated['meta']['slides'] = $slidesData;
        } else {
            $validated['meta']['slides'] = [];
            if (!empty($oldImagePaths)) {
                Storage::disk('public')->delete($oldImagePaths);
            }
        }

        $page->update($validated);

        return redirect()->back()->with('status', 'Страница успешно обновлена.');
    }

    public function destroy(Page $page): RedirectResponse
    { 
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
            'file' => [ 'url' => Storage::url($path) ]
        ]);
    }
}