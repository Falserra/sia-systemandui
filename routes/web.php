    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\AppointmentController;
    use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
    use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
    use App\Http\Controllers\Admin\UserController as AdminUserController;

    /*
    |--------------------------------------------------------------------------
    | Web Routes
    |--------------------------------------------------------------------------
    */

    // Root redirect
    Route::get('/', function () {
        return auth()->check()
            ? redirect()->route('dashboard')
            : redirect()->route('login');
    });

    // Guest-only routes
    Route::middleware('guest')->group(function () {
        Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login',   [AuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register',[AuthController::class, 'register'])->name('register.submit');
    });

    // Authenticated routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Student dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Appointments
        Route::prefix('appointments')->name('appointments.')->group(function () {
            Route::get('/',              [AppointmentController::class, 'index'])->name('index');
            Route::get('/book',          [AppointmentController::class, 'create'])->name('create');
            Route::post('/book',         [AppointmentController::class, 'store'])->name('store');
            Route::get('/{id}',          [AppointmentController::class, 'show'])->name('show');
            Route::post('/{id}/cancel',  [AppointmentController::class, 'cancel'])->name('cancel');
            Route::get('/slots',         [AppointmentController::class, 'getSlots'])->name('slots');
        });
    });

    // Admin/Registrar routes
    Route::middleware(['auth', 'role:admin,registrar'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // Appointment management
            Route::prefix('appointments')
                ->name('appointments.')
                ->group(function () {

                    Route::get('/', [AdminAppointmentController::class, 'index'])
                        ->name('index');

                    Route::post('/{id}/confirm', [AdminAppointmentController::class, 'confirm'])
                        ->name('confirm');

                    Route::post('/{id}/complete', [AdminAppointmentController::class, 'complete'])
                        ->name('complete');

                    Route::post('/{id}/cancel', [AdminAppointmentController::class, 'cancel'])
                        ->name('cancel');
                });

            // User management
            Route::prefix('users')
                ->name('users.')
                ->group(function () {

                    Route::get('/', [AdminUserController::class, 'index'])
                        ->name('index');

                    Route::post('/{id}/activate', [AdminUserController::class, 'activate'])
                        ->name('activate');

                    Route::post('/{id}/deactivate', [AdminUserController::class, 'deactivate'])
                        ->name('deactivate');
                });

        });