<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\QuestController;
use Illuminate\Support\Facades\Route;

// Halaman Awal = Login Terpadu (Admin, Member, Register, Guest)
Route::get('/', [AdminController::class, 'loginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.submit');
Route::post('/register-member', [AdminController::class, 'registerMember'])->name('member.register');
Route::get('/guest-enter', [AdminController::class, 'enterAsGuest'])->name('guest.enter');
Route::post('/member/logout', [AdminController::class, 'memberLogout'])->name('member.logout');

// Halaman Quest Board (Bisa diakses Member & Guest)
Route::get('/board', [QuestController::class, 'index'])->name('quests.index');
Route::post('/quest/{quest}/start', [QuestController::class, 'startQuest'])->name('quest.start');
Route::post('/quest-progress/{progress}/request-complete', [QuestController::class, 'requestComplete'])->name('quest.progress.request_complete');

// Admin Routes (Tetap dipertahankan agar rute lama tidak error)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/quest/create', [AdminController::class, 'createQuest'])->name('admin.create.quest');
    Route::post('/quest', [AdminController::class, 'storeQuest'])->name('admin.store.quest');
    Route::get('/quest/{quest}/edit', [AdminController::class, 'editQuest'])->name('admin.edit.quest');
    Route::put('/quest/{quest}', [AdminController::class, 'updateQuest'])->name('admin.update.quest');
    Route::delete('/quest/{quest}', [AdminController::class, 'deleteQuest'])->name('admin.delete.quest');
    Route::get('/quest/{quest}/progress', [AdminController::class, 'questProgress'])->name('admin.progress.quest');
    Route::delete('/quest/{quest}/progress/{progress}', [AdminController::class, 'completeProgress'])->name('admin.progress.complete');
    Route::patch('/member/{member}/toggle-role', [AdminController::class, 'toggleMemberRole'])->name('admin.member.toggle_role');
    Route::patch('/quest/{quest}/progress/{progress}/approve', [AdminController::class, 'approveProgress'])->name('admin.progress.approve');
    Route::delete('/quest/{quest}/progress/{progress}/reject', [AdminController::class, 'rejectProgress'])->name('admin.progress.reject');
    Route::delete('/member/{member}', [AdminController::class, 'deleteMember'])->name('admin.member.delete');


});
