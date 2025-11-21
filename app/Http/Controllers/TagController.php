<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;


class TagController extends Controller
{
      public function create()
    {
        return view('Tags.create');
    }

    public function index ()
    {
        $tags = Tag::all()->sortBy('name');
        return view ('Tags.index', compact('tags'));
    }


    public function show(Tag $tag){
        return view ('Tags.show', compact('tags'));
    }


    public function store(Request $request)
    {
        $request->validate([
                'name' => 'required'
            ]);
        Tag::create([
            'name' => $request->name
        ]);
        return redirect()->route('home')->with('successMessage', 'hai creato il tuo tag');
    }

}
