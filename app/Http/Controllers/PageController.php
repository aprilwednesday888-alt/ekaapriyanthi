<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function show($slug = 'beranda')
    {
        $page = Page::where('slug', $slug)->first();

        if (!$page) {
            return response("Halaman belum ada di database.", 404);
        }

        return view('page', compact('page'));
    }
}
