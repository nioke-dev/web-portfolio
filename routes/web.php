<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/proyek/{slug}', [PortfolioController::class, 'project'])->name('project.show');
Route::get('/sertifikasi', [PortfolioController::class, 'certifications'])->name('certifications.index');
Route::get('/dokumentasi', [PortfolioController::class, 'documents'])->name('documents.index');
Route::get('/blog', [PortfolioController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PortfolioController::class, 'blogDetail'])->name('blog.show');
