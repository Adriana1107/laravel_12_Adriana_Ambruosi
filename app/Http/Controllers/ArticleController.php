<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{


    public function index()
    {
        $articles = Article::with('tags')->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('articles.create', compact('tags'));
    }

     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'subtitle' => 'required|max:255',
            'body' => 'required',
            'tags' => 'array',
            
            
        ]);

       $article = Article::create([
        'title' => $request->title,
        'subtitle' => $request->subtitle,
        'body' => $request->body,

        
        
    ]);


        $article->tags()->attach($request->tags);
    
        return redirect()->route('articles.index')->with('success', 'Articolo creato con successo!');
    }


   public function show(Article $article)
{
    return view('articles.show', compact('article'));
}

    public function edit(Article $article)
    {

        $tags = Tag::all();
        return view('articles.edit', compact('article', 'tags'));
    }

        public function update(Request $request, Article $article)
        {

            
            $request->validate([
                'title' => 'required|max:255',
                'subtitle' => 'required|max:255',
                'body' => 'required',
            ]);
            
            $article->update([
                'title'=>$request->title,
                'subtitle'=>$request->subtitle,
                'body'=>$request->body,
            ]);
           
           
            if ($request->has('tags')) {
                $article->tags()->sync($request->tags);
            } else {
                $article->tags()->sync([]);
            }

            return redirect()->route('articles.index')->with('success', 'Articolo aggiornato con successo!'); 
        }
    public function destroy(Article $article)
    {

        $article->tags()->detach();
        $article->delete();

        return redirect()->route('articles.index');
    }


}
