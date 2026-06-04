<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $total_users = User::count();
        $total_categories = Category::count();
        $total_articles = Article::count();
        $total_authors = User::where('role', 'author')->count();
        return view('admin.index', compact('total_users', 'total_categories', 'total_articles', 'total_authors'));
    }
}
