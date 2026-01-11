<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\User;

class BlogPolicy
{
    /**
     * Determine whether the user can view any models.
     * Admins can view all, users can view published.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both users and admins can view blogs list
    }

    /**
     * Determine whether the user can view the model.
     * Users can only view published blogs, admins can view all.
     */
    public function view(User $user, Blog $blog): bool
    {
        if ($user->role->name === 'admin') {
            return true;
        }

        return $blog->status === Blog::STATUS_PUBLISHED && !$blog->trashed();
    }

    /**
     * Determine whether the user can create models.
     * Only admins can create blogs.
     */
    public function create(User $user): bool
    {
        return $user->role->name === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     * Only admins can update blogs.
     */
    public function update(User $user, Blog $blog): bool
    {
        return $user->role->name === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     * Only admins can delete blogs.
     */
    public function delete(User $user, Blog $blog): bool
    {
        return $user->role->name === 'admin';
    }

    /**
     * Determine whether the user can publish/unpublish the model.
     * Only admins can change blog status.
     */
    public function publish(User $user, Blog $blog): bool
    {
        return $user->role->name === 'admin';
    }
}
