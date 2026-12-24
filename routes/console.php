<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('dokumen:privatkan', function () {
    $public = Storage::disk('public');
    $private = Storage::disk('local');
    $moved = 0;

    foreach ([...$public->allFiles('ktp'), ...$public->allFiles('sim')] as $path) {
        if ($private->writeStream($path, $public->readStream($path)) === false) {
            $this->error("Gagal memindahkan $path");
            continue;
        }
        $public->delete($path);
        $moved++;
    }

    $this->info("$moved berkas dipindahkan ke penyimpanan privat.");
})->purpose('Pindahkan foto KTP dan SIM lama dari folder publik');
