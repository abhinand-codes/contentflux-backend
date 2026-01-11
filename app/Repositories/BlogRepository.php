<?php

namespace App\Repositories;

use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BlogRepository
{
    /**
     * Get unseen blogs for a user (only published blogs)
     */
    public function getUnseenForUser(int $userId)
    {
        return Blog::where('status', Blog::STATUS_PUBLISHED)
            ->whereDoesntHave('viewers', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->get();
    }

    /**
     * Get seen blogs for a user (only published blogs)
     */
    public function getSeenForUser(int $userId)
    {
        return Blog::where('status', Blog::STATUS_PUBLISHED)
            ->whereHas('viewers', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->get();
    }

    /**
     * Get all blogs (admin - no status filter)
     */
    public function getAll()
    {
        return Blog::latest()->get();
    }

    /**
     * Get paginated blogs (admin - no status filter)
     */
    public function getAllPaginated(int $perPage = 15)
    {
        return Blog::latest()->paginate($perPage);
    }

    /**
     * Get paginated unseen blogs for a user (only published blogs)
     */
    public function getUnseenForUserPaginated(int $userId, int $perPage = 15)
    {
        return Blog::where('status', Blog::STATUS_PUBLISHED)
            ->whereDoesntHave('viewers', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get paginated seen blogs for a user (only published blogs)
     */
    public function getSeenForUserPaginated(int $userId, int $perPage = 15)
    {
        return Blog::where('status', Blog::STATUS_PUBLISHED)
            ->whereHas('viewers', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get dashboard statistics for admin
     */
    public function getDashboardStats(): array
    {
        return [
            'total_blogs' => Blog::count(),
            'published_blogs' => Blog::where('status', Blog::STATUS_PUBLISHED)->count(),
            'draft_blogs' => Blog::where('status', Blog::STATUS_DRAFT)->count(),
            'total_views' => DB::table('blog_user_views')->count(),
        ];
    }
}
