<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'blogCount' => Blog::count(),
            'publishedCount' => Blog::published()->count(),
        ]);
    }
}
