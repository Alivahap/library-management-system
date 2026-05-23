<?php

use Illuminate\Support\Facades\Route;

//  API rotaları eklenirse onlar için stateful (oturum bazlı) CSRF koruma katmanı
Route::middleware(['auth:sanctum'])->group(function () {
    // API entegrasyon rotaları burada olur
});