<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\CannedReplyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\StaffTicketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->whereIn('locale', ['fa', 'en'])->name('locale.switch');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{portfolio}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/agreement', [PageController::class, 'agreement'])->name('agreement');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'home'])->name('account.home');
    Route::get('/account/profile', [AccountController::class, 'edit'])->name('profile.edit');
    Route::put('/account/profile', [AccountController::class, 'update'])->name('profile.update');

    Route::get('/account/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/account/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/account/tickets', [TicketController::class, 'store'])->middleware('throttle:tickets')->name('tickets.store');
    Route::get('/account/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/account/tickets/{ticket}/reply', [TicketController::class, 'reply'])->middleware('throttle:replies')->name('tickets.reply');
    Route::post('/account/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
    Route::post('/account/tickets/{ticket}/reopen', [TicketController::class, 'reopen'])->name('tickets.reopen');

    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');
});

Route::middleware(['auth', 'role:admin,support'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/tickets', [StaffTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [StaffTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [StaffTicketController::class, 'reply'])->middleware('throttle:replies')->name('tickets.reply');
    Route::patch('/tickets/{ticket}', [StaffTicketController::class, 'update'])->name('tickets.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/ban', [UserController::class, 'ban'])->name('users.ban');
    Route::delete('/users/{user}/ban', [UserController::class, 'unban'])->name('users.unban');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/portfolio', [AdminPortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/portfolio/create', [AdminPortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/portfolio', [AdminPortfolioController::class, 'store'])->name('portfolio.store');
    Route::get('/portfolio/{portfolio}/edit', [AdminPortfolioController::class, 'edit'])->name('portfolio.edit');
    Route::put('/portfolio/{portfolio}', [AdminPortfolioController::class, 'update'])->name('portfolio.update');
    Route::delete('/portfolio/{portfolio}', [AdminPortfolioController::class, 'destroy'])->name('portfolio.destroy');

    Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
    Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
    Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

    Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
    Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/canned', [CannedReplyController::class, 'index'])->name('canned.index');
    Route::post('/canned', [CannedReplyController::class, 'store'])->name('canned.store');
    Route::delete('/canned/{cannedReply}', [CannedReplyController::class, 'destroy'])->name('canned.destroy');

    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
});
