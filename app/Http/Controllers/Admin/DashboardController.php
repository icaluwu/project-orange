<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPosts = Post::count();
        $totalProducts = Product::count();
        $totalViews = Post::sum('views');
        
        // Placeholder for CTR as we don't track clicks explicitly yet
        $ctr = '2.4%'; 

        return view('admin.dashboard', compact('totalPosts', 'totalProducts', 'totalViews', 'ctr'));
    }
}
