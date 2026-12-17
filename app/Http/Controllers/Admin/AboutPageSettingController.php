<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAboutPageValueRequest;
use App\Http\Requests\Admin\StoreProcurementStepRequest;
use App\Http\Requests\Admin\UpdateAboutPageMissionsRequest;
use App\Http\Requests\Admin\UpdateAboutPageSettingRequest;
use App\Http\Requests\Admin\UpdateAboutPageStatisticRequest;
use App\Http\Requests\Admin\UpdateAboutPageValueRequest;
use App\Http\Requests\Admin\UpdateAboutPageValuesRequest;
use App\Http\Requests\Admin\UpdateAboutPageVisionRequest;
use App\Http\Requests\Admin\UpdateProcurementStepRequest;
use App\Http\Requests\Admin\UpdateProcurementStepsRequest;
use App\Services\AboutPageMissionService;
use App\Services\AboutPageSettingService;
use App\Services\AboutPageStatisticService;
use App\Services\AboutPageValueService;
use App\Services\ProcurementStepService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class AboutPageSettingController extends Controller
{
    public function __construct(
        private AboutPageSettingService $aboutPageSettingService,
        private AboutPageMissionService $aboutPageMissionService,
        private AboutPageValueService $aboutPageValueService,
        private ProcurementStepService $procurementStepService,
        private AboutPageStatisticService $aboutPageStatisticService
    ) {}

    public function edit(): View
    {
        return view('admin.about-page-settings.edit', [
            'settings' => $this->aboutPageSettingService->getSettings(),
            'vision' => $this->aboutPageMissionService->getVision(),
            'missions' => $this->aboutPageMissionService->getMissions(),
            'values' => $this->aboutPageValueService->paginate(),
            'procurementSteps' => $this->procurementStepService->paginate(),
            'statistics' => $this->aboutPageStatisticService->paginate(),
        ]);
    }

    // Pengaturan Hero

    public function update(
        UpdateAboutPageSettingRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageSettingService->update(
                $request->validated()
            );

            return $this->success(
                'Pengaturan Hero berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Pengaturan Hero gagal diperbarui.'
            );
        }
    }

    // Visi dan Misi

    public function updateVision(
        UpdateAboutPageVisionRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageMissionService->updateVision(
                $request->validated()
            );

            return $this->success('Visi berhasil diperbarui.');
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Visi gagal diperbarui.'
            );
        }
    }

    public function updateMissions(
        UpdateAboutPageMissionsRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageMissionService->updateMissions(
                $request->validated()['missions']
            );

            return $this->success(
                'Keempat misi berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Misi gagal diperbarui.'
            );
        }
    }

    // Statistik Halaman Tentang Kami

    public function updateStatistic(
        UpdateAboutPageStatisticRequest $request,
        int $statistic
    ): RedirectResponse {
        $record = $this->aboutPageStatisticService->find($statistic);

        abort_if($record === null, 404);

        try {
            $this->aboutPageStatisticService->update(
                $record,
                $request->validated()
            );

            return $this->success(
                'Statistik berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Statistik gagal diperbarui.'
            );
        }
    }

    // Nilai-nilai Kami

    public function storeValue(
        StoreAboutPageValueRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageValueService->store(
                $request->validated()
            );

            return $this->success('Nilai berhasil ditambahkan.');
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Nilai gagal ditambahkan.'
            );
        }
    }

    public function updateValues(
        UpdateAboutPageValuesRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageValueService->updateAll(
                $request->validated()['values']
            );

            return $this->success(
                'Semua nilai berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Nilai gagal diperbarui.'
            );
        }
    }

    public function updateValue(
        UpdateAboutPageValueRequest $request,
        int $value
    ): RedirectResponse {
        $record = $this->aboutPageValueService->find($value);

        abort_if($record === null, 404);

        try {
            $this->aboutPageValueService->update(
                $record,
                $request->validated()
            );

            return $this->success('Nilai berhasil diperbarui.');
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Nilai gagal diperbarui.'
            );
        }
    }

    public function destroyValue(
        int $value
    ): RedirectResponse {
        $record = $this->aboutPageValueService->find($value);

        abort_if($record === null, 404);

        try {
            $this->aboutPageValueService->delete($record);

            return $this->success('Nilai berhasil dihapus.');
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Nilai gagal dihapus.'
            );
        }
    }

    // Alur Pengadaan

    public function storeProcurementStep(
        StoreProcurementStepRequest $request
    ): RedirectResponse {
        try {
            $this->procurementStepService->store(
                $request->validated()
            );

            return $this->success(
                'Tahapan pengadaan berhasil ditambahkan.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Tahapan pengadaan gagal ditambahkan.'
            );
        }
    }

    public function updateProcurementSteps(
        UpdateProcurementStepsRequest $request
    ): RedirectResponse {
        try {
            $this->procurementStepService->updateAll(
                $request->validated()['steps']
            );

            return $this->success(
                'Semua tahapan pengadaan berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Tahapan pengadaan gagal diperbarui.'
            );
        }
    }

    public function updateProcurementStep(
        UpdateProcurementStepRequest $request,
        int $step
    ): RedirectResponse {
        $record = $this->procurementStepService->find($step);

        abort_if($record === null, 404);

        try {
            $this->procurementStepService->update(
                $record,
                $request->validated()
            );

            return $this->success(
                'Tahapan pengadaan berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Tahapan pengadaan gagal diperbarui.'
            );
        }
    }

    public function destroyProcurementStep(
        int $step
    ): RedirectResponse {
        $record = $this->procurementStepService->find($step);

        abort_if($record === null, 404);

        try {
            $this->procurementStepService->delete($record);

            return $this->success(
                'Tahapan pengadaan berhasil dihapus.'
            );
        } catch (Throwable $e) {
            return $this->failed(
                $e,
                'Tahapan pengadaan gagal dihapus.'
            );
        }
    }

    private function success(
        string $message
    ): RedirectResponse {
        return redirect()
            ->route('admin.about-page-settings.edit')
            ->with('success', $message);
    }

    private function failed(
        Throwable $e,
        string $message
    ): RedirectResponse {
        report($e);

        return back()
            ->withInput()
            ->with('error', $message.' Silakan coba lagi.');
    }
}
