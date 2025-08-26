<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Postgrado;

Route::get('/', Postgrado::class)->name('postgrado');
