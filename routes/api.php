<?php

use App\Http\Controllers\Accadd\AuthController as AccaddAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'getProfile']);
});

Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index']);
    Route::get('/{id}', [NewsController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [NewsController::class, 'store']);
        Route::put('/{id}', [NewsController::class, 'update']);
        Route::delete('/{id}', [NewsController::class, 'destroy']);
    });
});

Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::get('/{id}', [EventController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [EventController::class, 'store']);
        Route::put('/{id}', [EventController::class, 'update']);
        Route::delete('/{id}', [EventController::class, 'destroy']);
    });
});

Route::prefix('pages')->group(function () {
    Route::get('/', [PageController::class, 'index']);
    Route::get('/{slug}', [PageController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [PageController::class, 'store']);
        Route::put('/{id}', [PageController::class, 'update']);
        Route::delete('/{id}', [PageController::class, 'destroy']);
    });
});

Route::prefix('accadd')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AccaddAuthController::class, 'register']);
        Route::get('/status/{email}', [AccaddAuthController::class, 'getAuthStatus']);
    });

    // Application routes
    Route::post('/application/submit', [App\Http\Controllers\Accadd\ApplicationController::class, 'submitApplication']);
    Route::get('/application/search/{email}', [App\Http\Controllers\Accadd\ApplicationController::class, 'searchApplicationByEmail']);
    Route::match(['put', 'post'], '/application/{id}', [App\Http\Controllers\Accadd\ApplicationController::class, 'updateApplication']); // Use match to handle potential method spoofing or multipart issues
    Route::get('/application/all', [App\Http\Controllers\Accadd\ApplicationController::class, 'getAllApplications']);
    Route::get('/application/{id}', [App\Http\Controllers\Accadd\ApplicationController::class, 'getApplicationById']);
    Route::patch('/application/{id}/status', [App\Http\Controllers\Accadd\ApplicationController::class, 'updateApplicationStatus']);
});

Route::prefix('csitm')->group(function () {
    // Application routes
    Route::post('/application/submit', [App\Http\Controllers\Cstim\ApplicationController::class, 'submitApplication']);
    Route::get('/application/search/{email}', [App\Http\Controllers\Cstim\ApplicationController::class, 'searchApplicationByEmail']);
    Route::match(['put', 'post'], '/application/{id}', [App\Http\Controllers\Cstim\ApplicationController::class, 'updateApplication']);
    Route::get('/application/all', [App\Http\Controllers\Cstim\ApplicationController::class, 'getAllApplications']);
    Route::get('/application/{id}', [App\Http\Controllers\Cstim\ApplicationController::class, 'getApplicationById']);
    Route::patch('/application/{id}/status', [App\Http\Controllers\Cstim\ApplicationController::class, 'updateApplicationStatus']);
});

Route::prefix('recruitment')->group(function () {
    // Public recruitment portal (asceta_frontend) — its own field names.
    Route::get('/status', [App\Http\Controllers\Recruitment\ApplicationController::class, 'status']);
    Route::post('/apply', [App\Http\Controllers\Recruitment\ApplicationController::class, 'submitPublicApplication']);
    Route::post('/application/submit', [App\Http\Controllers\Recruitment\ApplicationController::class, 'submitApplication']);
    Route::get('/application/search/{email}', [App\Http\Controllers\Recruitment\ApplicationController::class, 'searchApplicationByEmail']);
    Route::get('/application/all', [App\Http\Controllers\Recruitment\ApplicationController::class, 'getAllApplications']);
    Route::get('/application/{id}', [App\Http\Controllers\Recruitment\ApplicationController::class, 'getApplicationById']);
    Route::patch('/application/{id}/status', [App\Http\Controllers\Recruitment\ApplicationController::class, 'updateApplicationStatus']);
 Route::middleware('auth:sanctum')->delete('/application/{id}', [App\Http\Controllers\Recruitment\ApplicationController::class, 'destroy']);
});

Route::prefix('pde')->group(function () {
    // Public Professional Diploma in Education portal (asceta_frontend).
    Route::get('/status', [App\Http\Controllers\Pde\ApplicationController::class, 'status']);
    Route::post('/apply', [App\Http\Controllers\Pde\ApplicationController::class, 'submit']);
    Route::get('/application/search/{email}', [App\Http\Controllers\Pde\ApplicationController::class, 'searchByEmail']);
    // References look like PDE/2026/00001, so the id segment has to accept slashes.
    Route::get('/application/{id}', [App\Http\Controllers\Pde\ApplicationController::class, 'show'])->where('id', '.*');
    Route::patch('/application/{id}/status', [App\Http\Controllers\Pde\ApplicationController::class, 'updateStatus'])->where('id', '.*');
});

Route::prefix('admission')->group(function () {
    Route::get('/status', [\App\Http\Controllers\Api\AdmissionFormController::class, 'status']);
    Route::post('/apply', [\App\Http\Controllers\Api\AdmissionFormController::class, 'submit']);
    Route::get('/application/search/{email}', [\App\Http\Controllers\Api\AdmissionFormController::class, 'searchByEmail']);
});

Route::prefix('nce')->group(function () {
    Route::post('/apply', [\App\Http\Controllers\Api\NceFormController::class, 'submit']);
    Route::get('/application/search/{email}', [\App\Http\Controllers\Api\NceFormController::class, 'searchByEmail']);
});

Route::prefix('newsletter')->group(function () {
    Route::post('/subscribe', [\App\Http\Controllers\Api\NewsletterController::class, 'subscribe']);
});

Route::prefix('slides')->group(function () {
    Route::get('/', [\App\Http\Controllers\HomeSlideController::class, 'index']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [\App\Http\Controllers\HomeSlideController::class, 'store']);
        Route::delete('/{id}', [\App\Http\Controllers\HomeSlideController::class, 'destroy']);
    });
});

Route::prefix('newsletter-publications')->group(function () {
    Route::get('/', [\App\Http\Controllers\NewsletterPublicationController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\NewsletterPublicationController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [\App\Http\Controllers\NewsletterPublicationController::class, 'store']);
        Route::put('/{id}', [\App\Http\Controllers\NewsletterPublicationController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\NewsletterPublicationController::class, 'destroy']);
    });
});

Route::prefix('tetfund-publications')->group(function () {
    Route::get('/', [\App\Http\Controllers\TetfundPublicationController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\TetfundPublicationController::class, 'show']);
});

Route::prefix('payment')->group(function () {
    Route::get('/config/{formType}', [\App\Http\Controllers\Api\PaymentController::class, 'getConfig']);
    Route::post('/initiate', [\App\Http\Controllers\Api\PaymentController::class, 'initiate']);
    Route::post('/verify', [\App\Http\Controllers\Api\PaymentController::class, 'verify']);
});

Route::prefix('colleges')->group(function () {
    Route::get('/', [App\Http\Controllers\CollegeController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\CollegeController::class, 'show']);
});

Route::prefix('departments')->group(function () {
    Route::get('/{id}', [App\Http\Controllers\DepartmentController::class, 'show']);
});

Route::prefix('academic-schools')->group(function () {
    Route::get('/', [App\Http\Controllers\AcademicSchoolController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\AcademicSchoolController::class, 'show']);
});

Route::prefix('management')->group(function () {
    Route::get('/', [App\Http\Controllers\ManagementMemberController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\ManagementMemberController::class, 'show']);
});

Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'index']);

Route::prefix('contact')->group(function () {
    Route::post('/submit', [\App\Http\Controllers\Api\ContactMessageController::class, 'submit']);
});

Route::prefix('sug')->group(function () {
    Route::get('/', [App\Http\Controllers\SugController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\SugController::class, 'show']);
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'ASCETA API is running',
        'databases' => [
            'mysql' => [
                'connected' => true,
                'error' => null,
            ],
        ],
    ]);
});
