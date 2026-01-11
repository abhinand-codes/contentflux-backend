<?php

namespace App\Services;

use App\Repositories\BlogRepository;
use App\Models\Blog;

class BlogService
{
    public function __construct(
        protected BlogRepository $blogRepository
    ) {}

    /**
     * Get all blogs with pagination (admin)
     */
    public function getAllPaginated(int $perPage = 15)
    {
        return $this->blogRepository->getAllPaginated($perPage);
    }

    /**
     * Create a new blog
     */
    public function create(array $data): Blog
    {
        return Blog::create($data);
    }

    /**
     * Update a blog
     */
    public function update(Blog $blog, array $data): bool
    {
        return $blog->update($data);
    }

    /**
     * Delete a blog
     */
    public function delete(Blog $blog): bool
    {
        return $blog->delete();
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): array
    {
        return $this->blogRepository->getDashboardStats();
    }
}
