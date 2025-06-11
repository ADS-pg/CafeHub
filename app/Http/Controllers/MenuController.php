<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $categories = MenuCategory::orderBy('sort_order')
            ->with(['items' => function ($query) {
                $query->where('is_published', true)->orderBy('name');
            }])
            ->get();

        return view('menu', compact('categories'));   
    }
}
