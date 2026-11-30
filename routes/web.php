<?php

use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TemplateController::class, 'index'])->name('templates.index');

Route::prefix('templates')->name('templates.')->group(function () {
    Route::post('/', [TemplateController::class, 'store'])->name('store');
    Route::post('/{template}', [TemplateController::class, 'update'])->name('update');
    Route::delete('/{template}', [TemplateController::class, 'destroy'])->name('destroy');
    Route::post('/{template}/duplicate', [TemplateController::class, 'duplicate'])->name('duplicate');
    Route::get('/{template}/preview', [TemplateController::class, 'previewPdf'])->name('preview');
});
