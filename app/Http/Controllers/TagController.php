<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;


class TagController extends Controller
{
      public function create()
    {
        return view('tags.create');
    }

    public function index ()
    {
        $tags = Tag::all()->sortBy('name');
        return view ('tags.index', compact('tags'));
    }


    public function show(Tag $tag){
        return view ('tags.show', compact('tag'));
    }


    public function store(Request $request)
    {
        $request->validate([
                'name' => 'required'
        ]);
        Tag::create([
            'name' => $request->name
        ]);
        return redirect()->route('tags.index')->with('successMessage', 'hai creato il tuo tag');
    }

}
