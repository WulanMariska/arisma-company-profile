<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ServicePageService;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private ServicePageService $servicePageService
    ) {}

    public function index(): View
    {
        return view(
            'web.services',
            $this->servicePageService->getServicePageData()
        );
    }

    public function show(string $slug): View
    {
        $data = $this->servicePageService->getServiceDetailData($slug);

        abort_if($data === null, 404);

        return view('web.service-detail', $data);
    }
}
