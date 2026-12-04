<?php

use App\PaymentProcessor;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('payments:expire', function (PaymentProcessor $processor): void {
    $count = $processor->expireOverdue();

    $this->info("{$count} pembayaran kedaluwarsa berhasil diproses.");
})->purpose('Tandai pembayaran pending yang sudah kedaluwarsa dan kembalikan stok');

Schedule::call(fn (PaymentProcessor $processor): int => $processor->expireOverdue())
    ->hourly()
    ->name('expire-overdue-payments');
