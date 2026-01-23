<?php

use App\Services\AiService;
use Illuminate\Http\Request;
use App\Services\ImageGenerator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;



Route::get('/', function () {
    return view('welcome');
});

// Route::get('/welcome1', function () {
//     return view('welcome1');
// });
// Route::get('/welcome2', function () {
//     return view('welcome2');
// });

// Route::get('/welcome3', function (Request $request) {
//     $image = new ImageGenerator(new AiService());
//     return $image->generate('Hello Image generated');
// //    return  Schema::getTypes();
//     // return Schema::getTableListing();
// //   return Schema::getTables();
// });
