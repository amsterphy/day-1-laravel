<?php

namespace App\Http\Controllers;

use App\Models\Articles;
use Illuminate\Http\Request;

class OuterController extends Controller
{
    public function index()
    {
        $articles = Articles::get();
        return view('home', [
            'title' => 'INI ADALAH SELURUH ARTIKEL',
            'articles' => $articles
        ]);
    }

    public function article_detail($id)
    {
        return view('article', [
            'title' => 'ARTIKEL ' . $id,
            'article' => Articles::find($id)
        ]);
    }
}
