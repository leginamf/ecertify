<?php

use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserSettingController;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// LANDING PAGE
Route::get('/', function () {
    $remaining = null;

    if (Auth::check()) {
        $freeLimit = (int) (Auth::user()->free_quota_limit ?? SubscriptionController::FREE_QUOTA_LIMIT);
        $remaining = max(0, $freeLimit - (int) Auth::user()->free_certificates_used);
    }

    $templates = \App\Models\Template::where('is_active', true)->latest()->get();

    return view('home', compact('remaining', 'templates'));
})->name('home');

// ROUTE PENGUNJUNG (GUEST)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// ROUTE PENGGUNA LOGIN (USER)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/dashboard/certificates/{certificate}/download', [UserDashboardController::class, 'downloadCertificate'])
        ->name('dashboard.certificates.download');
    Route::get('/dashboard/batches/{batch}/download-zip', [UserDashboardController::class, 'downloadBatchZip'])
        ->name('dashboard.batches.zip');
    Route::get('/dashboard/batches/{batch}/preview', [UserDashboardController::class, 'openInPreview'])
        ->name('dashboard.batches.preview');

    Route::get('/participants/template', [ParticipantController::class, 'downloadTemplate'])
        ->name('participants.template');

    Route::get('/participants/preview', [ParticipantController::class, 'showPreview'])
        ->name('participants.preview.show');

    Route::post('/participants/preview', [ParticipantController::class, 'preview'])
        ->name('participants.preview');

    Route::patch('/participants/preview/{index}', [ParticipantController::class, 'updatePreviewCertificate'])
        ->whereNumber('index')
        ->name('participants.preview.update');

    Route::get('/certificates/create/{template}', function ($template) {
        $selectedTemplate = \App\Models\Template::query()
            ->where('slug', $template)
            ->when(is_numeric($template), fn ($query) => $query->orWhere('id', (int) $template))
            ->first();

        $builtIn = [
            'elegant-gold',
            'modern-blue',
            'academic-green',
            'classic-black',
        ];

        abort_unless($selectedTemplate || in_array($template, $builtIn, true), 404);

        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        $sessionData = session('certificateData', []);
        $userLogoSlots = $authUser ? $authUser->resolvedOrganizationLogos() : [1 => null, 2 => null, 3 => null, 4 => null];
        $sessionLogoSlots = is_array($sessionData['logo_slots'] ?? null) ? $sessionData['logo_slots'] : [];

        $mergedLogoSlots = [];
        for ($slot = 1; $slot <= 4; $slot++) {
            $mergedLogoSlots[$slot] = !empty($sessionLogoSlots[$slot])
                ? $sessionLogoSlots[$slot]
                : ($userLogoSlots[$slot] ?? null);
        }

        $syncedCertificateData = array_merge($sessionData, [
            'organization_name' => ($sessionData['organization_name'] ?? '') !== ''
                ? $sessionData['organization_name']
                : ($authUser?->organization_name ?? ''),
            'signer_name' => ($sessionData['signer_name'] ?? '') !== ''
                ? $sessionData['signer_name']
                : ($authUser?->default_signer_name ?? ''),
            'signer_position' => ($sessionData['signer_position'] ?? '') !== ''
                ? $sessionData['signer_position']
                : ($authUser?->default_signer_position ?? ''),
            'logo_slots' => $mergedLogoSlots,
        ]);

        return view('certificates.create', [
            'template' => $selectedTemplate ? ($selectedTemplate->slug ?? $selectedTemplate->id) : $template,
            'templateModel' => $selectedTemplate,
            'certificateData' => $syncedCertificateData,
            'participants' => session('certificateParticipants', []),
            'logoSlots' => $mergedLogoSlots,
            'userProfile' => $authUser,
        ]);
    })->name('certificates.create');

    Route::get('/pengaturan', [UserSettingController::class, 'edit'])->name('user.settings.edit');
    Route::put('/pengaturan/profil', [UserSettingController::class, 'updateProfile'])->name('user.settings.profile.update');
    Route::put('/pengaturan/password', [UserSettingController::class, 'updatePassword'])->name('user.settings.password.update');

    Route::get('/berlangganan', [SubscriptionController::class, 'index'])->name('user.subscription.index');
    Route::post('/berlangganan/beli-kuota', [SubscriptionController::class, 'buyQuota'])->name('user.subscription.buy');

    Route::get('/certificates/download/{index}', [ParticipantController::class, 'downloadCertificate'])
        ->whereNumber('index')
        ->name('certificates.download');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

//QR CODE
Route::get('/signer/{verification_code}', function (string $verificationCode) {
    $certificate = Certificate::with('batch')
        ->where('verification_code', $verificationCode)
        ->firstOrFail();

    $batch = $certificate->batch ?? null;
    $resolved = $certificate->resolvedBatchData();

    return view('certificates.signer-identity', [
        'certificate' => $certificate,
        'batch' => $batch,
        'resolved' => $resolved,
    ]);
})->name('certificates.signer');

// ROUTE CMS ADMIN
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
        Route::get('/batches', [CmsController::class, 'batches'])->name('batches.index');
        Route::get('/batches/create', [CmsController::class, 'createBatch'])->name('batches.create');
        Route::post('/batches', [CmsController::class, 'storeBatch'])->name('batches.store');
        Route::get('/batches/{batch}', [CmsController::class, 'showBatch'])->name('batches.show');
        Route::get('/batches/{batch}/edit', [CmsController::class, 'editBatch'])->name('batches.edit');
        Route::put('/batches/{batch}', [CmsController::class, 'updateBatch'])->name('batches.update');
        Route::delete('/batches/{batch}', [CmsController::class, 'destroyBatch'])->name('batches.destroy');
        Route::get('/certificates', [CmsController::class, 'certificates'])->name('certificates.index');
        Route::get('/certificates/{certificate}/download', [CmsController::class, 'downloadPdf'])->name('certificates.download');
        Route::delete('/certificates/{certificate}', [CmsController::class, 'destroyCertificate'])->name('certificates.destroy');
        Route::get('/users', [CmsController::class, 'users'])->name('users.index');
        Route::patch('/users/{user}/reset-quota', [CmsController::class, 'resetQuota'])->name('users.reset-quota');
        Route::get('/templates', [CmsController::class, 'templates'])->name('templates.index');
        Route::post('/templates', [CmsController::class, 'storeTemplate'])->name('templates.store');
        Route::patch('/templates/{template}/toggle', [CmsController::class, 'toggleTemplate'])->name('templates.toggle');
        Route::delete('/templates/{template}', [CmsController::class, 'destroyTemplate'])->name('templates.destroy');
    });

    