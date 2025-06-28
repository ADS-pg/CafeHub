<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = MenuCategory:: with('items')->orderBy('sort_order')->paginate(15);
        return view('admin.menu_categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.menu_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated =$request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'description' => 'nullable|string|max:1000'
        ]);

        if (!isset($validated['sort_order'])) {
            $validated ['sort_order'] = 0;
        }
        MenuCategory::create($validated);
        return redirect()->route('admin.menu-categories.index')->with('status', 'Категория успешно создана.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuCategory $menuCategory): View
    {
        return view('admin.menu_categories.edit', ['category' => $menuCategory]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuCategory $menuCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'description' => 'nullable|string|max:1000'
        ]);

        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = 0;
        }

        $menuCategory->update($validated);

        return redirect()->route('admin.menu-categories.index')->with('status', 'Категория меню успешно обновлена.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuCategory $menuCategory): RedirectResponse
    {
        $menuCategory->delete();

        return redirect()->route('admin.menu-categories.index')->with('status', 'Категория меню успешно удалена.');
    }
}
