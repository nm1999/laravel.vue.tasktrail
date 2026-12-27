<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Api\FCMTokenController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\OrganizationContactController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\SuperAdmin\AccountController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Routes
Route::get('/', [HomeController::class,'index'])->middleware('guest')->name('home');
Route::get('/organizations/contact', [OrganizationContactController::class, 'create'])->name('organizations.contact');
Route::post('/organizations/contact', [OrganizationContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('organizations.contact.store');

Route::prefix('/api/v1')->middleware('auth')->group(function () {
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('api.notifications.unread-count');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.read');
    Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('api.notifications.mark-all-read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('api.notifications.destroy');
    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])->name('api.notifications.destroy-all');
    
    // Firebase Cloud Messaging (FCM) Token Routes
    Route::post('/notifications/fcm-token', [FCMTokenController::class, 'store'])->name('api.fcm-token.store');
    Route::post('/notifications/fcm-token/unsubscribe', [FCMTokenController::class, 'unsubscribe'])->name('api.fcm-token.unsubscribe');
    Route::get('/notifications/fcm-tokens', [FCMTokenController::class, 'index'])->name('api.fcm-tokens.index');
    Route::delete('/notifications/fcm-tokens/{token}', [FCMTokenController::class, 'destroy'])->name('api.fcm-token.destroy');
});

Route::get('/ops/start-reverb', function (Request $request) {
    $expectedToken = env('OPS_START_TOKEN');
    $providedToken = (string) ($request->query('token') ?: $request->header('X-OPS-TOKEN', ''));

    if (empty($expectedToken) || ! hash_equals((string) $expectedToken, $providedToken)) {
        abort(403);
    }

    Artisan::call('ops:start-reverb');

    return response()->json([
        'message' => 'Reverb startup command executed.',
        'output' => trim(Artisan::output()),
    ]);
});


// Admin Routes (Protected)
Route::middleware(['auth', 'role:admin'])->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class,'index'])->name('dashboard');
    Route::get('/notifications', [AdminDashboardController::class,'notifications'])->name('notifications');
    Route::get('/contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::patch('/contact-messages/{contactMessage}/read', [ContactMessageController::class, 'markAsRead'])->name('contact-messages.read');
    Route::patch('/tasks/{task}/assignees', [TaskController::class, 'updateAssignees'])->name('tasks.assignees.update');
    Route::delete('/tasks/{task}/assignees/{user}', [TaskController::class, 'removeAssignee'])->name('tasks.assignees.remove');
    Route::post('/tasks/{task}/comments', [TaskController::class, 'storeComment'])->name('tasks.comments.store');
    Route::resource('/tasks', TaskController::class)->names('tasks');
    Route::patch('/employees/{employee}/role', [EmployeeController::class, 'updateRole'])->name('employees.role');
    Route::patch('/employees/{employee}/status', [EmployeeController::class, 'updateStatus'])->name('employees.status');
    Route::resource('/employees', EmployeeController::class)->names('employees');
    Route::get('/settings', [SettingsController::class,'index'])->name('settings.index');
    Route::patch('/settings/appearance', [SettingsController::class,'updateAppearance'])->name('settings.appearance');
    Route::patch('/settings/profile', [SettingsController::class,'updateProfile'])->name('settings.profile');
    Route::patch('/settings/password', [SettingsController::class,'updatePassword'])->name('settings.password');
    Route::patch('/settings/notifications', [SettingsController::class,'updateNotifications'])->name('settings.notifications');
    Route::patch('/settings/security', [SettingsController::class,'updateSecurity'])->name('settings.security');
    Route::post('/logout', [AdminDashboardController::class,'logout'])->name('logout');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('/super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/accounts', AccountController::class)->names('accounts');
    Route::patch('/accounts/{account}/status', [AccountController::class, 'updateStatus'])->name('accounts.status');
    Route::post('/logout', [SuperAdminDashboardController::class, 'logout'])->name('logout');
});

// Employee Routes (Protected)
Route::middleware(['auth'])->prefix('/employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class,'index'])->name('dashboard');
    Route::get('/tasks', [EmployeeDashboardController::class,'tasks'])->name('tasks');
    Route::get('/tasks/{task}', [EmployeeDashboardController::class, 'showTask'])->name('tasks.show');
    Route::post('/tasks/{task}/comments', [EmployeeDashboardController::class, 'storeComment'])->name('tasks.comments.store');
    Route::patch('/tasks/{task}/status', [EmployeeDashboardController::class, 'updateTaskStatus'])->name('tasks.status');
    Route::get('/notifications', [EmployeeDashboardController::class,'notifications'])->name('notifications');
});

// Shared Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::resource('notifications', NotificationController::class)->only(['index', 'destroy']);
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('notifications/{notification}/unread', [NotificationController::class, 'markAsUnread'])->name('notifications.unread');
    Route::patch('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('notifications', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');

    Route::resource('workspaces', WorkspaceController::class);
    Route::resource('activities', ActivityController::class)->only(['index', 'store']);
    Route::get('user/activities', [ActivityController::class, 'userActivities'])->name('user.activities');
    Route::get('tasks/{task}/activities', [ActivityController::class, 'taskLog'])->name('tasks.activities');
});

require __DIR__.'/auth.php';
