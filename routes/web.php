<?php

use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserSettingController;
use Illuminate\Support\Facades\Route;
use App\Models\Certificate;
use App\Http\Controllers\SubscriptionController;


// LANDING PAGE
Route::get('/', function () {
    $remaining = null;

    if (Auth::check()) {
        $remaining = max(0, 5 - Auth::user()->free_certificates_used);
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
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/participants/template', [ParticipantController::class, 'downloadTemplate'])
        ->name('participants.template');

    Route::post('/participants/preview', [ParticipantController::class, 'preview'])
        ->name('participants.preview');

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

        return view('certificates.create', [
            'template' => $selectedTemplate ? ($selectedTemplate->slug ?? $selectedTemplate->id) : $template,
            'templateModel' => $selectedTemplate,
            'certificateData' => session('certificateData', []),
            'participants' => session('certificateParticipants', []),
        ]);
    })->name('certificates.create');

    Route::middleware('auth')->group(function () {
        Route::get('/pengaturan', [UserSettingController::class, 'edit'])->name('user.settings.edit');
        Route::put('/pengaturan/profil', [UserSettingController::class, 'updateProfile'])->name('user.settings.profile.update');
        Route::put('/pengaturan/password', [UserSettingController::class, 'updatePassword'])->name('user.settings.password.update');
});

    Route::get('/certificates/download/{index}', [ParticipantController::class, 'downloadCertificate'])
        ->whereNumber('index')
        ->name('certificates.download');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
    Route::get('/berlangganan', [SubscriptionController::class, 'index'])->name('user.subscription.index');
    Route::post('/berlangganan/beli-kuota', [SubscriptionController::class, 'buyQuota'])->name('user.subscription.buy');

//QR CODE
Route::get('/signer/{verification_code}', function (string $verificationCode) {
    $certificate = Certificate::with('batch') // sesuaikan nama relasi ke batch/template jika ada
        ->where('verification_code', $verificationCode)
        ->firstOrFail();

    $batch = $certificate->batch ?? null;

    return view('certificates.signer-identity', [
        'certificate' => $certificate,
        'batch' => $batch,
    ]);
})->name('certificates.signer');

// ROUTE CMS ADMIN
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
        Route::get('/batches', [CmsController::class, 'batches'])->name('batches.index');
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

    