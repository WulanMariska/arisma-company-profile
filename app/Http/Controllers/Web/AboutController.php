<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AboutPageService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(
        private AboutPageService $aboutPageService
    ) {}

    public function index(): View
    {
        return view(
            'web.about',
            $this->aboutPageService->getAboutPageData()
        );
    }
}
