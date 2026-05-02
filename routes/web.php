<?php

use App\Livewire\Admin\CategoryManage;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ListingsManage;
use App\Livewire\Admin\SubCategoryManage;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Home;
use App\Livewire\ListingDetail;
use App\Livewire\ListingPage;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

Route::get('/listing/{categorySlug?}/{subCategorySlug?}', ListingPage::class)->name('listing-page');
Route::get('/detail/{slug}', ListingDetail::class)->name('listing-detail');

Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', Register::class)->name('register');
    Route::get('/login', Login::class)->name('login');
});
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:sanctum', config('jetstream.auth_session'), 'verified']], function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/category', CategoryManage::class)->name('category');
    Route::get('/sub-category', SubCategoryManage::class)->name('sub-category');
    Route::get('/listings', ListingsManage::class)->name('listings');

});
