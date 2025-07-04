<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;


class PageController extends Controller
{
    public function home(): View
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        return view('home', compact('page'));
    }

    public function contact(): View
    {
        $page = Page::where('slug', 'contact')->firstOrFail();
        return view('contact', compact('page'));
    }

    public function show(Page $page): View
    {
        return view('pages.show', compact('page'));
    }

    public function about()
    {
        $page = Page::where('slug', 'about')->firstOrFail();
        return view('pages.show', compact('page'));
    }
}
