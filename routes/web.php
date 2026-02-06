<?php

use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\ContactController;
use App\Models\Application;
use App\Models\medical_job;
use App\Models\accepted_applicant;




Route::get('/', function () {
$jop = medical_job::orderBy('id', 'desc')->get();    $acceptedapplicants=accepted_applicant::all();
    return view('welcome',['acceptedapplicants'=>$acceptedapplicants,'jop'=>$jop]);
});
Route::get('/about',[FirstController::class,'about']);
Route::get('/formgop/{jopid}',[ApplicationController::class,'formgop']);//صفحه التقديم
Route::get('/jops',[FirstController::class,'jops']);//جلب الوضايف
Route::get('/Contact',[FirstController::class,'Contact']);
Route::post('/storesendContact',[FirstController::class,'storesendContact']);//ارسال التواصل المستخدم
Route::get('/services',[FirstController::class,'services']);
Route::get('/Readmore',[FirstController::class,'Readmore']);
Route::get('/Readmore',[FirstController::class,'Readmore']);
Route::get('/acceptedapplicants',[FirstController::class,'acceptedapplicants']);//المقبولين

Route::post('/apply', [ApplicationController::class, 'store']);




// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



Route::get('/dashboard', function () {
    $jopadmin = medical_job::all();
    $application=Application::all();
    $acceptedapplicants=accepted_applicant::all();
    return view('dashboard',['jpadmin'=>$jopadmin,'application'=>$application,'acceptedapplicants'=>$acceptedapplicants]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/jopadmin', [DashboardController::class, 'jopadmin']);
    Route::get('/addjop', [DashboardController::class, 'addjop']);
    Route::post('/storeaddjop', [DashboardController::class, 'storeaddjop']);
    Route::get('/deletejop/{id}', [DashboardController::class, 'deletejop']);
    Route::get('/editjop/{id}', [DashboardController::class, 'editjop']);
    Route::post('/storeeditjop', [DashboardController::class, 'storeeditjop']);
    Route::get('/application',[DashboardController::class,'application']);
    Route::get('/addacceptedapplicants',[DashboardController::class,'addacceptedapplicants']);//اضافه مقبول جديد
    Route::post('/storeaddacceptedapplicants',[DashboardController::class,'storeaddacceptedapplicants']);//تخزين المقبول الجديد
    Route::prefix('admin')->group(function() {
    Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts');

});
});

require __DIR__.'/auth.php';
