<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Property;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'blogCount' => Blog::count(),
            'publishedCount' => Blog::published()->count(),
            'pendingProperties' => Property::where('status', 'pending')->count(),
            'liveProperties' => Property::published()->count(),
        ]);
    }
}
