<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $fillable = ['post_name', 'summary', 'body', 'url', 'author_name'];

    protected $casts = [
        'tags' => 'array'
    ];
}
