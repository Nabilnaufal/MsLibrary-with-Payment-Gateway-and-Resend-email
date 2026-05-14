<?php

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

// Admin
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\OverdueController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
// Member
use App\Http\Controllers\Member\BorrowedController;
use App\Http\Controllers\Member\CardController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\HistoryController;
use App\Http\Controllers\Member\MembershipController;
use App\Http\Controllers\Member\PasswordController;
use App\Http\Controllers\Member\PlanController;
use App\Http\Controllers\Member\ProfileController;
// Super Admin
use App\Http\Controllers\SuperAdmin\AdminManagementController;
use App\Http\Controllers\SuperAdmin\AdminUserController;
use App\Http\Controllers\SuperAdmin\AnalyticsController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->get('/dashboard', function () {

        $user = auth()->user();

        if ($user->role == 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('member.dashboard');
    })
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| MEMBER
|--------------------------------------------------------------------------
*/

Route::prefix('member')
    ->name('member.')
    ->middleware(['auth', 'verified', 'role:member'])
    ->group(function () {

        Route::get('/dashboard', [MemberDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/borrowed', [BorrowedController::class, 'index'])
            ->name('borrowed');

        Route::get('/history', [HistoryController::class, 'index'])
            ->name('history');

        Route::get('/card', [CardController::class, 'index'])
            ->name('card');

        Route::get('/card/download', [CardController::class, 'download'])
            ->name('card.download');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/password', [PasswordController::class, 'edit'])
            ->name('password');

        Route::put('/password', [PasswordController::class, 'update'])
            ->name('password.update');

        Route::get('/plan', [PlanController::class, 'index'])
            ->name('plan');

    });

// midtrans
Route::middleware(['auth'])->group(function () {
    Route::post('/membership/pay', [MembershipController::class, 'pay'])
        ->name('membership.pay');

    Route::get('/membership/success/{orderId}', [MembershipController::class, 'success'])
        ->name('membership.success');

    Route::get('/membership/pending/{orderId}', [MembershipController::class, 'pending'])
        ->name('membership.pending');
});

Route::post('/midtrans/membership/notification', [MembershipController::class, 'notification'])
    ->name('midtrans.membership.notification');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'role:admin,superadmin'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | RESOURCES
        |--------------------------------------------------------------------------
        */

        Route::resource('books', BookController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('borrowings', BorrowingController::class);
        Route::resource('members', MemberController::class);

        /*
        |--------------------------------------------------------------------------
        | BORROWING RETURN
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/borrowings/return',
            [BorrowingController::class, 'returnBook']
        )->name('borrowings.return');

        /*
        |--------------------------------------------------------------------------
        | OVERDUE
        |--------------------------------------------------------------------------
        */

        Route::get('/overdue', [OverdueController::class, 'index'])
            ->name('overdue.index');

        Route::post('/overdue/{borrowing}/remind', [OverdueController::class, 'sendReminder'])
            ->name('overdue.remind');

        Route::post('/overdue/remind-all', [OverdueController::class, 'sendAllReminders'])
            ->name('overdue.remind-all');

        /*
        |--------------------------------------------------------------------------
        | MEMBER ACTIONS
        |--------------------------------------------------------------------------
        */

        Route::post('/members/{member}/suspend', [MemberController::class, 'suspend'])
            ->name('members.suspend');

        Route::post('/members/{member}/activate', [MemberController::class, 'activate'])
            ->name('members.activate');

        /*
        |--------------------------------------------------------------------------
        | REPORTS
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::post('/reports/generate', [ReportController::class, 'generate'])
            ->name('reports.generate');

        Route::get('/reports/{report}/download', [ReportController::class, 'download'])
            ->name('reports.download');

        /*
        |--------------------------------------------------------------------------
        | ACTIVITY
        |--------------------------------------------------------------------------
        */

        Route::get('/activity', [ActivityController::class, 'index'])
            ->name('activity.index');

        /*
        |--------------------------------------------------------------------------
        | SETTINGS
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['auth', 'verified', 'role:superadmin'])
    ->group(function () {

        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('admins', AdminUserController::class);

        Route::post('/admins/{admin}/suspend', [AdminUserController::class, 'suspend'])
            ->name('admins.suspend');

        Route::post('/admins/{admin}/activate', [AdminUserController::class, 'activate'])
            ->name('admins.activate');

        Route::get('/analytics', [AnalyticsController::class, 'index'])
            ->name('analytics.index');

        Route::get('/analytics/export', [AnalyticsController::class, 'export'])
            ->name('analytics.export');

        Route::patch('/admins/{user}/status', [AdminManagementController::class, 'toggleStatus'])
            ->name('admins.status');

        Route::delete('/admins/{user}', [AdminManagementController::class, 'destroy'])
            ->name('admins.destroy');
    });
