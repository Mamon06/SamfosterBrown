<?php

use App\Livewire\Auth\LoginComponent;
use App\Livewire\Backend\AIModel\IndexComponent;
use App\Livewire\Backend\BadgeCategory\CategoryIndex;
use App\Livewire\Backend\Dashboard\DashboardIndex;
use App\Livewire\Backend\Langfuse\IndexComponent as LangfuseIndexComponent;
use Illuminate\Support\Facades\Route;

Route::get('/', LoginComponent::class)->name('login');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardIndex::class)->name('dashboard');
    // badges category
    Route::get('/badges-category', CategoryIndex::class)->name('badges.category');
    // ai model chose
    Route::get('/chose-model', IndexComponent::class)->name('chose.model');
    Route::get('/update-langfuse', LangfuseIndexComponent::class)->name('update.langfuse');
});
