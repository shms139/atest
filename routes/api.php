<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post("/register",[AuthController::class,"register"]);// إما ابتبعتن مو بالبدي ولو غيييت يصح أو بوست وبالبدي
// لاحظ رسالة أكسبت جيسون بالهيدر ولو بالغيت لكن يرسلها عكس البدي
Route::post("/login",[AuthController::class,"login"]);
Route::middleware('auth:sanctum')->group(function (){
Route::get("/logout",[AuthController::class,"logout"]);

Route::prefix("student")->group(function (){
    Route::post("/",[StudentController::class,'store']);// بعتت بوست بدون شي معناتا روح ل

});
});
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
