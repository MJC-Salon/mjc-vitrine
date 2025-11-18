<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    


    protected $fillable = [
        "title",
        "slug",
        "short_content",
        "link",
        "color",
        "text_color",
        'img',
    ];

    
}
