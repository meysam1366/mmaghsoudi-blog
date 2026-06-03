<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return view('pages.articles');
    }

    public function show($id)
    {
        return view('pages.article');
    }
}
