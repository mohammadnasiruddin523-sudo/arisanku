<?php
use App\Http\Controllers\{AdminController,AuthController,DashboardController}; use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'show'])->name('login');Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1')->name('login.attempt');});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/',DashboardController::class)->name('dashboard');
 Route::get('/kelompok',[AdminController::class,'groups'])->name('groups'); Route::post('/kelompok',[AdminController::class,'saveGroup'])->name('groups.store'); Route::put('/kelompok/{id}',[AdminController::class,'saveGroup'])->name('groups.update'); Route::delete('/kelompok/{id}',[AdminController::class,'deleteGroup'])->name('groups.destroy');
 Route::get('/anggota',[AdminController::class,'members'])->name('members'); Route::post('/anggota',[AdminController::class,'saveMember'])->name('members.store'); Route::put('/anggota/{id}',[AdminController::class,'saveMember'])->name('members.update'); Route::delete('/anggota/{id}',[AdminController::class,'deleteMember'])->name('members.destroy');
 Route::get('/iuran',[AdminController::class,'dues'])->name('dues'); Route::post('/iuran/generate',[AdminController::class,'generateDues'])->name('dues.generate');
 Route::get('/pembayaran',[AdminController::class,'payments'])->name('payments'); Route::post('/pembayaran',[AdminController::class,'recordPayment'])->name('payments.store'); Route::post('/pembayaran/{id}/verifikasi',[AdminController::class,'verifyPayment'])->name('payments.verify');
 Route::get('/jadwal',[AdminController::class,'schedules'])->name('schedules'); Route::post('/jadwal',[AdminController::class,'saveSchedule'])->name('schedules.store');
 Route::get('/pengundian',[AdminController::class,'draws'])->name('draws'); Route::post('/pengundian',[AdminController::class,'createDraw'])->name('draws.store'); Route::post('/pengundian/{id}/mulai',[AdminController::class,'executeDraw'])->name('draws.execute');
 Route::get('/pemenang',fn(AdminController $c)=>$c->simple('winners'))->name('winners'); Route::get('/pengeluaran',fn(AdminController $c)=>$c->simple('expenses'))->name('expenses'); Route::get('/pengumuman',fn(AdminController $c)=>$c->simple('announcements'))->name('announcements'); Route::get('/laporan',[AdminController::class,'reports'])->name('reports'); Route::view('/pengaturan','admin.settings')->name('settings');
});
