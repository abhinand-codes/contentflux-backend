<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Services\UserBlogService;
use Illuminate\Http\Request;

class BlogFeedController extends Controller
{
    public function __construct(
        protected UserBlogService $service
    ) {}

    public function unseen(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $blogs = $this->service->unseenBlogs($request->user()->id, $perPage);
        return $this->paginatedResponse($blogs);
    }

    public function seen(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $blogs = $this->service->seenBlogs($request->user()->id, $perPage);
        return $this->paginatedResponse($blogs);
    }
}
