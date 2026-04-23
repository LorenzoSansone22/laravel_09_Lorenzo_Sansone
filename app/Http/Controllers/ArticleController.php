<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5',
            'subtitle' => 'required',
            'body' => 'required|max:2000',
            'img' => 'image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        $img = null;
        if ($request->hasFile('img')) {
            $img = $request->file('img')->store('articles', 'public');
        }

        Article::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'body' => $request->body,
            'img' => $img,
        ]);

        return redirect()->route('homepage')->with('success', 'Articolo creato con successo!');
    }
}