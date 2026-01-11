<?php

namespace App\Services;

use App\Repositories\BlogRepository;

class UserBlogService
{
    public function __construct(
        protected BlogRepository $blogRepository
    ) {}

    public function unseenBlogs(int $userId, int $perPage = 15)
    {
        return $this->blogRepository->getUnseenForUserPaginated($userId, $perPage);
    }

    public function seenBlogs(int $userId, int $perPage = 15)
    {
        return $this->blogRepository->getSeenForUserPaginated($userId, $perPage);
    }
}
