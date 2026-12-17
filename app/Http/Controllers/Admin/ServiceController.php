<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceService $serviceService
    ) {}

    public function index(): View
    {
        return view('admin.services.index', [
            'services' => $this->serviceService->paginate(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $this->serviceService->store($request->validated());

        return redirect()
            ->route('admin.service-details.index')
            ->with('success', 'Layanan atau produk berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service->load([
                'detailContent',
                'detailItems',
            ]),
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
            ->with('success', 'Layanan dan seluruh detail berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->serviceService->delete($service);

        return redirect()
            ->route('admin.service-details.index')
            ->with('success', 'Layanan dan seluruh detail berhasil dihapus.');
    }
}
