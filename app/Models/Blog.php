<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'title',
        'content',
        'image_path',
        'status',
    ];

    public function viewers()
    {
        return $this->belongsToMany(User::class, 'blog_user_views')
                    ->withPivot('viewed_at');
    }
}


