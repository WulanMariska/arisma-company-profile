<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\HomePageService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private HomePageService $homePageService
    ) {}

    public function index(): View
    {
        return view(
            'web.home',
            $this->homePageService->getHomePageData()
        );
    }
}