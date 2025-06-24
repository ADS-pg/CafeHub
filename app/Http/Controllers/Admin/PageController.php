<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; 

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
            'content' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' 
        ]);

        // ЛОГИКА СОХРАНЕНИЯ ИЗОБРАЖЕНИЯ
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
            'content' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // <-- ВАЛИДАЦИЯ ИЗОБРАЖЕНИЯ
        ]);

        // ЛОГИКА ОБНОВЛЕНИЯ ИЗОБРАЖЕНИЯ
        if ($request->hasFile('image')) {
            // Удаляем старое изображение, если оно есть
            if ($page->image_path) {
                Storage::disk('public')->delete($page->image_path);
            }
            // Сохраняем новое и записываем путь
            $validated['image_path'] = $request->file('image')->store('page_images', 'public');
        }

        $page->update($validated);

        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно обновлена.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        // ЛОГИКА УДАЛЕНИЯ ИЗОБРАЖЕНИЯ ВМЕСТЕ СО СТРАНИЦЕЙ
        if ($page->image_path) {
            Storage::disk('public')->delete($page->image_path);
        }
        
        $page->delete();
        return redirect()->route('admin.pages.index')->with('status', 'Страница успешно удалена.');
    }
}
