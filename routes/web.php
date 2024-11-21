<?php

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SkemaController;
use App\Http\Controllers\TempatController;
use App\Http\Controllers\PengujiController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InstansiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\SignatureController;

use League\OAuth2\Server\AuthorizationServer;
use App\Http\Controllers\BackgroundController;
use App\Http\Controllers\EventSkemaController;
use App\Http\Controllers\JenisEventController;

use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\User\NilaiController;
use App\Http\Controllers\RentangNilaiController;
use App\Http\Controllers\User\RincianController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\EventUsersController;
use App\Http\Controllers\User\RincianNilaiController;
use App\Http\Controllers\ClientRegistrationController;
use App\Http\Controllers\CustomAuthorizationController;
use Laravel\Passport\Http\Controllers\ClientController;
use App\Http\Controllers\User\SertifikatUsersController;
use App\Http\Controllers\User\SertifikasiUsersController;
use App\Http\Controllers\User\RincianSertifikatController;
use App\Http\Controllers\User\RincianSertifikasiController;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Laravel\Passport\Http\Controllers\AuthorizationController;
use Laravel\Passport\Http\Controllers\TransientTokenController;
use Laravel\Passport\Http\Controllers\DenyAuthorizationController;
use Laravel\Passport\Http\Controllers\PersonalAccessTokenController;
use Laravel\Passport\Http\Controllers\ApproveAuthorizationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group([
    'as' => 'passport.',
    'prefix' => config('passport.path', 'oauth'),
    'namespace' => 'App\Http\Controllers',
], function () {

    Route::get('/authorize', [
        'uses' => 'CustomAuthorizationController@authorize',
        'as' => 'authorizations.authorize',
        'middleware' => 'auth',
    ]);
});

Route::get('/',fn() => redirect('/login'));

Route::group(['prefix' => 'user', 'middleware' => 'auth'], function(){
    Route::resource('dashboard',DashboardController::class);
    Route::resource('nilai',NilaiController::class);
    Route::resource('event-user',EventUsersController::class);
    Route::resource('sertifikasi-user',SertifikasiUsersController::class);
    Route::get('cetak-sertifikasi',[SertifikasiUsersController::class,'cetak'])->name('cetak-sertifikasi.cetak');
    Route::resource('rincian-user',RincianController::class);
    Route::resource('rincian-sertifikasi',RincianSertifikasiController::class);
});

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function(){
    //---------------------------- CRUD SSO Client -------------------------------------------------//
    Route::get('/sso-client', [ClientRegistrationController::class, 'index'])->name('sso-client.index');
    Route::post('/sso-client', [ClientRegistrationController::class, 'store'])->name('sso-client.store');
    Route::delete('/sso-client/{id}', [ClientRegistrationController::class, 'destroy'])->name('sso-client.destroy');
    //---------------------------- END CRUD SSO Client ---------------------------------------------//

    Route::get('/dashboard',fn() => view('admin.dashboard'))->name('dashboard');

    Route::resource('/event', EventController::class);
    Route::resource('/penilaian', PenilaianController::class);
    Route::get('/event/{event}/rincian/', [EventController::class, 'show'])->name('event.rincian');

    Route::get('/event/{event}/skema/create/', [EventSkemaController::class, 'create'])->name('event-skema.create');
    Route::get('/event/{event}/skema/{skema}/edit/', [EventSkemaController::class, 'edit'])->name('event-skema.edit');
    Route::get('/event/{event}/skema/{skema}/rincian', [EventSkemaController::class, 'show'])->name('event-skema.show');
    Route::get('/event/{event}/skema/{skema}/add-student', [EventSkemaController::class, 'addStudent'])->name('event-skema.add');
    Route::post('/event/{event}/skema/', [EventSkemaController::class, 'store'])->name('event-skema.store');
    Route::delete('/event/{event}/skema/{skema}', [EventSkemaController::class, 'destroy'])->name('event-skema.delete');
    Route::put('/event/{event}/skema/{skema}', [EventSkemaController::class, 'update'])->name('event-skema.update');
    Route::post('/event/{event}/skema/{skema}/students', [EventSkemaController::class, 'storeStudents'])->name('event-skema.store-student');
    Route::delete('/event/skema/{skema}/students/{id}', [EventSkemaController::class, 'destroyStudents'])->name('event-skema.delete-student');


    Route::group(['prefix' => 'master'], function () {
        Route::resource('tandatangan',SignatureController::class);
        Route::resource('skema', SkemaController::class);
        Route::resource('background', BackgroundController::class);
        Route::resource('/user', UserController::class);
        Route::resource('/penguji', PengujiController::class);
        Route::resource('/instansi', InstansiController::class);
        Route::resource('/jenis-event', JenisEventController::class);
        Route::resource('/tempat', TempatController::class);
        Route::resource('/rentang-nilai', RentangNilaiController::class);
    });
    Route::resource('sertifikat', SertifikatController::class);
    Route::resource('profile', ProfileController::class)->except(['edit', 'show']);
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    // jquery
    Route::get('/peserta/instansi/{instansi}/event-skema/{skema}', [EventSkemaController::class, 'search'])->name('getPeserta');

});

// AJAX Request
Route::get('penilaian/fetchEventData/{id}', [PenilaianController::class, 'fetchEventData']);
Route::get('penilaian/fetchSkemaData/{id}', [PenilaianController::class, 'fetchSkemaData']);
Route::get('penilaian/fetchPesertaData/{id}', [PenilaianController::class, 'fetchPesertaData']);
Route::get('penilaian/fetchNilaiData/{id}', [PenilaianController::class, 'fetchNilaiData']);
Route::get('penilaian/fetchInisialData', [PenilaianController::class, 'fetchInisialData']);

Route::post('penilaian/storeNilaiData', [PenilaianController::class, 'storeNilaiData']);
Route::delete('penilaian/destroyNilaiData/{id}', [PenilaianController::class, 'destroyNilaiData']);


require __DIR__.'/auth.php';
