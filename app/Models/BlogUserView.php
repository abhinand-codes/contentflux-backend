<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogUserView extends Model
{
    protected $fillable = [
        'user_id',
        'blog_id',
        'viewed_at',
    ];

    public $timestamps = false;
}
