<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogUserView;
use Illuminate\Http\Request;

class BlogViewController extends Controller
{
    public function show(Blog $blog)
    {
        $this->authorize('view', $blog);
        
        return $this->successResponse($blog);
    }

    public function store(Request $request, Blog $blog)
    {
        $this->authorize('view', $blog);
        
        BlogUserView::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'blog_id' => $blog->id,
            ],
            [
                'viewed_at' => now(),
            ]
        );

        return $this->successResponse(['viewed' => true], 'Blog marked as viewed');
    }
}
