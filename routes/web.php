<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return pipe("Hello World | snake | upper");
});
