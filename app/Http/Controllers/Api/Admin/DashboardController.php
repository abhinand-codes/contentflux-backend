<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\BlogService;

class DashboardController extends Controller
{
    public function __construct(
        protected BlogService $blogService
    ) {}

    public function dashboard()
    {
        $stats = $this->blogService->getDashboardStats();
        
        return $this->successResponse($stats);
    }
}
