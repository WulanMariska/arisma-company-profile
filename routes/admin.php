
<?php

use App\Http\Controllers\Admin\FooterContentController;
use App\Http\Controllers\Admin\GlobalSettingController;
use App\Http\Controllers\Admin\PriceRequestSettingController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\HomePageContentController;
use App\Http\Controllers\Admin\HomePageFeatureController;
use App\Http\Controllers\Admin\ContactFormSettingController;
use App\Http\Controllers\Admin\AboutPageSettingController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\ContactPageSettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceDetailController;
use App\Http\Controllers\Admin\ServicePageSettingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ==========================================
        // DASHBOARD
        // ==========================================

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ==========================================
        // DATA LAYANAN DAN PRODUK
        // ==========================================

        Route::resource('services', ServiceController::class)
            ->except(['show']);

        // ==========================================
        // PENGATURAN HALAMAN LAYANAN
        // ==========================================

        Route::get('/service-page-settings', [ServicePageSettingController::class, 'edit'])
            ->name('service-page-settings.edit');

        Route::put('/service-page-settings', [ServicePageSettingController::class, 'update'])
            ->name('service-page-settings.update');

        // ==========================================
        // DETAIL LAYANAN DAN PRODUK
        // ==========================================

        Route::get('/service-details', [ServiceDetailController::class, 'index'])
            ->name('service-details.index');

        Route::get('/service-details/{service}/edit', [ServiceDetailController::class, 'edit'])
            ->name('service-details.edit');

        Route::put('/service-details/{service}', [ServiceDetailController::class, 'update'])
            ->name('service-details.update');

        Route::delete('/service-details/{service}', [ServiceDetailController::class, 'destroy'])
            ->name('service-details.destroy');

        // ==========================================
        // PENGATURAN HALAMAN TENTANG KAMI
        // ==========================================

        Route::get('/about-page-settings', [AboutPageSettingController::class, 'edit'])
            ->name('about-page-settings.edit');

        // Pengaturan Hero
        Route::put('/about-page-settings', [AboutPageSettingController::class, 'update'])
            ->name('about-page-settings.update');

        // Visi dan Misi
        Route::put('/about-page-settings/vision', [AboutPageSettingController::class, 'updateVision'])
            ->name('about-page-settings.update-vision');

        Route::put('/about-page-settings/missions', [AboutPageSettingController::class, 'updateMissions'])
            ->name('about-page-settings.update-missions');

        // Statistik
        Route::put('/about-page-settings/statistics/{statistic}', [AboutPageSettingController::class, 'updateStatistic'])
            ->name('about-page-settings.statistics.update');

        // Nilai-nilai Kami
        Route::post('/about-page-settings/values', [AboutPageSettingController::class, 'storeValue'])
            ->name('about-page-settings.values.store');

        Route::put('/about-page-settings/values', [AboutPageSettingController::class, 'updateValues'])
            ->name('about-page-settings.values.update-all');

        Route::put('/about-page-settings/values/{value}', [AboutPageSettingController::class, 'updateValue'])
            ->name('about-page-settings.values.update');

        Route::delete('/about-page-settings/values/{value}', [AboutPageSettingController::class, 'destroyValue'])
            ->name('about-page-settings.values.destroy');

        // Alur Pengadaan
        Route::post('/about-page-settings/procurement-steps', [AboutPageSettingController::class, 'storeProcurementStep'])
            ->name('about-page-settings.procurement-steps.store');

        Route::put('/about-page-settings/procurement-steps', [AboutPageSettingController::class, 'updateProcurementSteps'])
            ->name('about-page-settings.procurement-steps.update-all');

        Route::put('/about-page-settings/procurement-steps/{step}', [AboutPageSettingController::class, 'updateProcurementStep'])
            ->name('about-page-settings.procurement-steps.update');

        Route::delete('/about-page-settings/procurement-steps/{step}', [AboutPageSettingController::class, 'destroyProcurementStep'])
            ->name('about-page-settings.procurement-steps.destroy');

        // ==========================================
        // CMS GALERI
        // ==========================================

        Route::get('/galleries', [GalleryController::class, 'index'])
            ->name('galleries.index');

        Route::get('/galleries/create', [GalleryController::class, 'create'])
            ->name('galleries.create');

        Route::post('/galleries', [GalleryController::class, 'store'])
            ->name('galleries.store');

        // Pengaturan Hero Galeri
        Route::get('/galleries/settings', [GalleryController::class, 'settings'])
            ->name('galleries.settings.edit');

        Route::put('/galleries/settings', [GalleryController::class, 'updateSettings'])
            ->name('galleries.settings.update');

        Route::get('/galleries/{gallery}/edit', [GalleryController::class, 'edit'])
            ->name('galleries.edit');

        Route::put('/galleries/{gallery}', [GalleryController::class, 'update'])
            ->name('galleries.update');

        Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])
            ->name('galleries.destroy');

        // ==========================================
        // KONTAK
        // ==========================================

        Route::get('/contact-page-settings', [ContactPageSettingController::class, 'edit'])
            ->name('contact-page-settings.edit');

        Route::put('/contact-page-settings', [ContactPageSettingController::class, 'update'])
            ->name('contact-page-settings.update');

        // PESAN MASUK

        Route::get('/contact-messages', [ContactMessageController::class, 'index'])
            ->name('contact-messages.index');

        Route::get('/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])
            ->name('contact-messages.show');

        Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])
            ->name('contact-messages.destroy');

        // ==========================================
        // SETTING KONTAK
        // ==========================================

        Route::get('/contact-form-settings', [ContactFormSettingController::class, 'edit'])
            ->name('contact-form-settings.edit');

        Route::put('/contact-form-settings', [ContactFormSettingController::class, 'update'])
            ->name('contact-form-settings.update');

        // BIDANG LAYANAN FORMULIR KONTAK

        Route::post('/contact-form-services', [ContactFormSettingController::class, 'storeService'])
            ->name('contact-form-services.store');

        Route::put('/contact-form-services/{contactFormService}', [ContactFormSettingController::class, 'updateService'])
            ->name('contact-form-services.update');

        Route::patch('/contact-form-services/{contactFormService}/status', [ContactFormSettingController::class, 'toggleServiceStatus'])
            ->name('contact-form-services.toggle-status');

        Route::delete('/contact-form-services/{contactFormService}', [ContactFormSettingController::class, 'destroyService'])
            ->name('contact-form-services.destroy');

        // ALUR SETELAH MENGIRIM PESAN

        Route::post('/contact-process-steps', [ContactPageSettingController::class, 'storeStep'])
            ->name('contact-process-steps.store');

        Route::put('/contact-process-steps/{step}', [ContactPageSettingController::class, 'updateStep'])
            ->name('contact-process-steps.update');

        Route::patch('/contact-process-steps/{step}/status', [ContactPageSettingController::class, 'toggleStepStatus'])
            ->name('contact-process-steps.toggle-status');

        Route::delete('/contact-process-steps/{step}', [ContactPageSettingController::class, 'destroyStep'])
            ->name('contact-process-steps.destroy');

        // ==========================================
        // PENGATURAN HALAMAN BERANDA
        // ==========================================

        // Hero Beranda
        Route::get('/home-page-settings', [HomePageController::class, 'edit'])
            ->name('home-page-settings.edit');

        Route::put('/home-page-settings', [HomePageController::class, 'update'])
            ->name('home-page-settings.update');

        // Pengaturan Konten Beranda
        Route::get('/home-page-content', [HomePageContentController::class, 'edit'])
            ->name('home-page-content.edit');

        Route::put('/home-page-content', [HomePageContentController::class, 'update'])
            ->name('home-page-content.update');

        // Keunggulan Beranda
        Route::resource('home-page-features', HomePageFeatureController::class)
            ->except(['show']);

        
        // Pengaturan Card Permintaan Harga
        Route::get('/price-request-settings', [PriceRequestSettingController::class, 'edit'])
            ->name('price-request-settings.edit');

        Route::put('/price-request-settings', [PriceRequestSettingController::class, 'update'])
            ->name('price-request-settings.update');

        
       // Pengaturan Global - CTA
        Route::get('/global-settings/cta', [GlobalSettingController::class, 'editCta'])
            ->name('global-settings.cta.edit');

        Route::put('/global-settings/cta', [GlobalSettingController::class, 'updateCta'])
            ->name('global-settings.cta.update');

        // Pengaturan Global - Footer
        Route::get('/global-settings/footer', [GlobalSettingController::class, 'editFooter'])
            ->name('global-settings.footer.edit');

        Route::put('/global-settings/footer', [GlobalSettingController::class, 'updateFooter'])
            ->name('global-settings.footer.update');

        
        
// ==========================================
// PENGELOLAAN KONTEN FOOTER
// ==========================================

        // Quick Link
        Route::post('/global-settings/footer/links', [FooterContentController::class, 'storeLink'])
            ->name('global-settings.footer.links.store');

        Route::put('/global-settings/footer/links/{id}', [FooterContentController::class, 'updateLink'])
            ->name('global-settings.footer.links.update');

        Route::patch('/global-settings/footer/links/{id}/status', [FooterContentController::class, 'toggleLink'])
            ->name('global-settings.footer.links.toggle-status');

        Route::delete('/global-settings/footer/links/{id}', [FooterContentController::class, 'destroyLink'])
            ->name('global-settings.footer.links.destroy');

        // Kategori Produk dan Layanan
        Route::post('/global-settings/footer/categories/{type}', [FooterContentController::class, 'storeCategory'])
            ->name('global-settings.footer.categories.store');

        Route::put('/global-settings/footer/categories/{type}/{id}', [FooterContentController::class, 'updateCategory'])
            ->name('global-settings.footer.categories.update');

        Route::patch('/global-settings/footer/categories/{type}/{id}/status', [FooterContentController::class, 'toggleCategory'])
            ->name('global-settings.footer.categories.toggle-status');

        Route::delete('/global-settings/footer/categories/{type}/{id}', [FooterContentController::class, 'destroyCategory'])
            ->name('global-settings.footer.categories.destroy');

    });

