<?php

use Illuminate\Support\Facades\Route;

/*
| API routes are intentionally unused. Do not register this file in bootstrap/app.php
| and do not expose unauthenticated CRUD here.
*/
Route::middleware('auth')->get('/user', function () {
    abort(404);
});
