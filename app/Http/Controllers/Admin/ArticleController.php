<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('admin.article.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.article.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $article = new Article();
        $article->user_id = 1;
        $article->category_id = $request->category_id;
        $article->title = $request->title;
        $article->excerpt = $request->excerpt;
        $article->description = $request->description;
        $article->tags = implode(',', $request->tags);
        $article->image = $request->file('image') != null ? $this->upload_image($request->file('image')) : '';
        $article->status = $request->status == 1 ? 1 : 0;
        $article->special = $request->special == 1 ? 1 : 0;
        $article->save();
        return redirect()->route('panel.articles.index');
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('admin.article.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $article->user_id = 1;
        $article->category_id = $request->category_id;
        $article->title = $request->title;
        $article->excerpt = $request->excerpt;
        $article->description = $request->description;
        $article->tags = implode(',', $request->tags);
        $article->image = $request->file('image') != null ? $this->upload_image($request->file('image')) : $article->image;
        $article->status = $request->status == 1 ? 1 : 0;
        $article->special = $request->special == 1 ? 1 : 0;
        $article->save();
        return redirect()->route('panel.articles.index');
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);
        $article->delete();
        return redirect()->route('panel.articles.index', ['user' => request()->user()->id]);
    }

    public function upload_image($file)
    {
        $file_name = $file->getClientOriginalName();
        $file->move(public_path('images'), $file_name);
        return '/images/'.$file_name;
    }
}
