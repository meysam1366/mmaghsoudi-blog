<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $articles_special = Article::where('special', 1)->latest()->limit(3)->get();
        return view('index', compact('articles_special'));
    }
}
