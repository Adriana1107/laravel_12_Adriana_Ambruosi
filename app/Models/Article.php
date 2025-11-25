<?php

namespace App\Models;


use App\Models\Tag;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
 protected $fillable = [
    'title',
    'body',
    'subtitle',
    ];


    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

}