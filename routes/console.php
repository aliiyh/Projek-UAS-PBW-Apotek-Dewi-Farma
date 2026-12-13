<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Rute Konsol
|--------------------------------------------------------------------------
|
| Berkas ini merupakan tempat Anda dapat mendefinisikan semua perintah konsol
| berbasis Closure. Setiap Closure dikaitkan dengan sebuah instans perintah,
| yang memungkinkan pendekatan sederhana untuk berinteraksi dengan metode
| input/output (IO) dari masing-masing perintah tersebut.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
