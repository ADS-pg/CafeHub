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
    protected array $systemPages = ['home', 'about'];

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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' 
        ]);

        $validated['content'] = json_decode($validated['content'], true);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('page_images', 'public');
        }

        Page::create($validated);

        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно создана.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages')->ignore($page->id), Rule::notIn($this->systemPages)],
            'content' => 'required|json', 
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' 
        ]);

        $validated['content'] = json_decode($validated['content'], true);

        if ($request->hasFile('image')) {
            if ($page->image_path) {
                Storage::disk('public')->delete($page->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('page_images', 'public');
        } elseif (empty($validated['image_path'])) {
            $validated['image_path'] = $page->image_path;
        }

        $page->update($validated);

        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно обновлена.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->image_path) {
            Storage::disk('public')->delete($page->image_path);
        }
        
        $page->delete();
        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно удалена.');
    }

    // Новый метод для загрузки изображений в редактор
    public function uploadImage(Request $request)
    {
        // Валидируем файл
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => 0, 'error' => $validator->errors()->first('image')]);
        }

        // Сохраняем файл и получаем путь
        $path = $request->file('image')->store('editor_images', 'public');

        // Возвращаем ответ в формате, который ожидает Editor.js
        return response()->json([
            'success' => 1,
            'file' => [
                'url' => Storage::url($path)
            ]
        ]);
    }
}