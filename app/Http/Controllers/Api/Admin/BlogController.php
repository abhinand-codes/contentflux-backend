<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Http\Requests\ToggleBlogStatusRequest;
use App\Services\BlogService;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function __construct(
        protected BlogService $blogService
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Blog::class);
        
        $perPage = $request->get('per_page', 15);
        $blogs = $this->blogService->getAllPaginated($perPage);
        return $this->paginatedResponse($blogs);
    }

    public function store(StoreBlogRequest $request)
    {
        $data = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $blog = $this->blogService->create([
            'title'      => $data['title'],
            'content'    => $data['content'],
            'image_path' => $imagePath,
            'status'     => $data['status'] ?? Blog::STATUS_DRAFT,
        ]);

        return $this->successResponse($blog, 'Blog created successfully', 201);
    }

    public function show(Blog $blog)
    {
        $this->authorize('view', $blog);
        
        return $this->successResponse($blog);
    }

    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($blog->image_path) {
                Storage::disk('public')->delete($blog->image_path);
            }
            $data['image_path'] = $request->file('image')->store('blogs', 'public');
        }

        $updateData = [
            'title' => $data['title'],
            'content' => $data['content'],
        ];

        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
        }

        if (isset($data['image_path'])) {
            $updateData['image_path'] = $data['image_path'];
        }

        $this->blogService->update($blog, $updateData);

        return $this->successResponse($blog->fresh(), 'Blog updated successfully');
    }

    public function destroy(Blog $blog)
    {
        $this->authorize('delete', $blog);
        
        $this->blogService->delete($blog);
        
        return $this->successResponse(null, 'Blog deleted successfully');
    }

    public function toggleStatus(ToggleBlogStatusRequest $request, Blog $blog)
    {
        $data = $request->validated();
        
        $this->blogService->update($blog, ['status' => $data['status']]);
        
        return $this->successResponse($blog->fresh(), 'Blog status updated successfully');
    }
}
