<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GalleryPageService;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private GalleryPageService $galleryPageService
    ) {}

    public function index(): View
    {
        return view(
            'web.gallery',
            $this->galleryPageService->getGalleryPageData()
        );
    }
}