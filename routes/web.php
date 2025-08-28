<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Public (Guest) Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
})->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home');

    // Projects
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/resolve', [ProjectController::class, 'resolve'])->name('projects.resolve');

    // Project members
    Route::post('/projects/{project}/members',  [ProjectController::class, 'addMember'])->name('projects.addMember');
    Route::delete('/projects/{project}/members/{user}', [ProjectController::class, 'removeMember'])->name('projects.removeMember');

    // Tasks (both “All Tasks” and nested under project)
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::resource('projects.tasks', TaskController::class)->shallow();

    // Attachments
    Route::post('/projects/{project}/tasks/{task}/attachments',        [AttachmentController::class, 'store'])->name('attachments.store');
    Route::delete('/projects/{project}/tasks/{task}/attachments/{id}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // Members (users)
    Route::get('/members',           [MemberController::class, 'index'])->name('members.index');
    Route::post('/members',          [MemberController::class, 'store'])->name('members.store');
    Route::patch('/members/{user}',  [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');

    // Profile
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Comments on tasks
    Route::post('/tasks/{task}/comments', [CommentController::class, 'store'])->name('comments.store');
});

Route::redirect('/home', '/')->name('home.redirect');
Route::get('/health', fn () => response()->json(['ok' => true]))->name('health');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
