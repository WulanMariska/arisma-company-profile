<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use App\Services\GalleryService;
use App\Services\ServiceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly ServiceService $serviceService,
        private readonly GalleryService $galleryService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only('action');

        return view('admin.dashboard', [
            'activities' => $this->activityLogService->paginate($filters),
            'activityCounts' => $this->activityLogService->getCounts(),

            'serviceCount' => $this->serviceService->countAll(),
            'galleryCount' => $this->galleryService->countAll(),
            'websitePageCount' => 6,
        ]);
    }
}
