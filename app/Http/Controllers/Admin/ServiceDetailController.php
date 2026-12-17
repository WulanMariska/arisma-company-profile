<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Services\ServiceService;
use App\Services\ServiceDetailContentService;
use App\Services\ServiceDetailItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceDetailController extends Controller
{
    public function __construct(
        private ServiceService $serviceService,
        private ServiceDetailContentService $contentService,
        private ServiceDetailItemService $itemService
    ) {}

    public function index(): View
    {
        return view('admin.service-details.index', [
            'services' => $this->serviceService->paginate(20),
        ]);
    }

    public function edit(Service $service): View
    {
        return view('admin.service-details.edit', [
            'service' => $service,
            'content' => $this->contentService->getByService($service),
            'items' => $this->itemService->getAllItems($service),
        ]);
    }

    public function update(
        UpdateServiceRequest $request,
        Service $service
    ): RedirectResponse {
        $this->serviceService->update(
            $service,
            $request->validated()
        );

        return redirect()
            ->route('admin.service-details.index')
            ->with('success', 'Data layanan, produk, dan seluruh detail berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->serviceService->delete($service);

        return redirect()
            ->route('admin.service-details.index')
            ->with('success', 'Layanan atau produk beserta seluruh detailnya berhasil dihapus.');
    }
}
