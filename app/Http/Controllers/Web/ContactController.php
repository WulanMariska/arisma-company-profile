<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ContactPageService;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        private ContactPageService $contactPageService
    ) {}

    public function index(): View
    {
        return view(
            'web.contact',
            $this->contactPageService->getContactPageData()
        );
    }
}
