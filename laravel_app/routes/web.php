<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {

    // DD(DB::getDatabaseName());

    return view('welcome');
});