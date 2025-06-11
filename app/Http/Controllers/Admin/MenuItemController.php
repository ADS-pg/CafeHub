<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $items = MenuItem::with('category')->latest()->paginate(15);
        return view('admin.menu_items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = MenuCategory::orderBy('name')->get();
        return view('admin.menu_items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'menu_category_id' => 'required|exists:menu_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_vegetarian' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_vegetarian'] = $request->has('is_vegetarian');
        $validated['is_published'] = $request->has('is_published');

        $validated['category_id'] = $validated['menu_category_id'];
        unset($validated['menu_category_id']);

        if (!isset($validatedData['is_published'])) {
        $validatedData['is_published'] = true; // Устанавливаем true по умолчанию
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('menu_images', 'public');
        }

        MenuItem::create($validated);

        return redirect()->route('admin.menu-items.index')->with('status', 'Блюдо успешно создано.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuItem $menuItem): View
    {
        $categories = MenuCategory::orderBy('name')->get();
        return view('admin.menu_items.edit', [
            'item' => $menuItem,
            'categories' => $categories 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'menu_category_id' => 'required|exists:menu_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_vegetarian' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_vegetarian'] = $request->has('is_vegetarian');
        $validated['is_published'] = $request->has('is_published');

        $validated['category_id'] = $validated['menu_category_id'];
        unset($validated['menu_category_id']);

        if (!isset($validatedData['is_published'])) {
        $validatedData['is_published'] = false; // Или true, в зависимости от логики: если чекбокс не отмечен, то false
        }

        if ($request->hasFile('image')) {

            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('menu_images', 'public');
        }

        $menuItem->update($validated);

        return redirect()->route('admin.menu-items.index')->with('status', 'Блюдо успешно обновлено.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        if ($menuItem->image_path) {
            Storage::disk('public')->delete($menuItem->image_path);
        }

        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')->with('status', 'Блюдо успешно удалено.');
    }
}
