<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//  login


Route::get('/login',[AuthController::class, 'index']);
Route::get('/register',[AuthController::class, 'register']);
Route::get('/logout',[AuthController::class, 'logout']);
Route::post('/postregister',[AuthController::class, 'postRegister']);
Route::post('/postlogin',[AuthController::class, 'postLogin']);


Route::get('/', function () {
    return view('admin.index');
});

Route::middleware(['guard','check.auth'])->group(function () {

    Route::get('/template', function () {
        return view('admin.template');
    });

Route::get('/dashboard',[InformationController::class,'homecv'])->name('admin.home');
Route::get('/profile',[InformationController::class,'profile'])->name('admin.profile');


//     Route::view('/personal', 'admin.personal');
//     Route::view('/addpersonal', 'admin.personal');
//     Route::view('/personaldetail', 'admin.personaldetail');
//     Route::view('/education', 'admin.Education');
//     Route::view('/educationdetail', 'admin.educationdetail');
//     Route::view('/experience', 'admin.Experience');
//     Route::view('/certificates', 'admin.certificates');
//     Route::view('/skills', 'admin.Skills');
//     Route::view('/activities', 'admin.activities');
//     Route::view('/download', 'admin.cv');



// Route::POST('/addpersonal',[InformationController::class,'add']);
// Route::POST('/adduser',[InformationController::class,'adduser']);

// Route::any('/personaldetail',[InformationController::class,'display']);
// Route::get('deletepersonal/{id}', [InformationController::class, 'delete']);

// Route::get('/personal/edit/{id}', [InformationController::class,'editpersonal'])->name('EditpersonalDetail');
// Route::post('/personal/update/{id}',[InformationController::class,'updatepersonal'])->name('updatepersonalDetail');

// Route::any('/education/create', [InformationController::class, 'addeducation'])->name('Education');

// Route::any('/educationdetail',[InformationController::class,'show']);
// Route::get('deleteeducation/{id}', [InformationController::class, 'deleteeducation']);

// Route::get('/edit/{id}', [InformationController::class,'editeducation'])->name('EditeducationDetail');
// Route::post('/update/{id}',[InformationController::class,'updateeducation'])->name('updateducation');

// Route::post('/experience/create', [InformationController::class, 'addexperience'])->name('Experience');
// Route::any('/experiencedetail',[InformationController::class,'showexperience']);

// Route::get('deleteexperience/{id}', [InformationController::class, 'deleteexperience']);

// Route::get('/experiencedetail/edit/{id}', [InformationController::class,'editexperience'])->name('Editexperience');
// Route::post('/experiencedetail/update/{id}', [InformationController::class,'updateexperience'])->name('updateexperience');

// Route::post('/skills', [InformationController::class,'addSkills'])->name('skills');
// Route::get('deleteskill/{id}', [InformationController::class, 'deleteskills']);
// Route::any('/skilldetail',[InformationController::class,'showskills']);
// Route::get('editskill/{id}', [InformationController::class,'editskills'])->name('Editskill');
// Route::post('updateskill/{id}', [InformationController::class,'updateskill'])->name('updateskill');

// Route::post('/certificate/create', [InformationController::class, 'storeCertificates'])->name('certificates');
// Route::any('/certificatedetail',[InformationController::class,'showcertificates']);
// Route::get('deletecertificates/{id}', [InformationController::class, 'deletecertificates']);
// Route::get('/certificates/edit/{id}', [InformationController::class, 'editCertificates'])->name('editCertificates');
// Route::post('/certificates/update/{id}', [InformationController::class, 'updateCertificates'])->name('updateCertificates');

// Route::post('/activities', [InformationController::class, 'storeactivities'])->name('activities');
// Route::get('/activitiesdetail', [InformationController::class, 'showactivities']);
// Route::get('deleteactivities/{id}', [InformationController::class, 'deleteactivities']);
// Route::any('/activities/edit/{id}', [InformationController::class, 'editActivities'])->name('editactivities');
// Route::post('/activities/update/{id}', [InformationController::class, 'updateActivities'])->name('updateactivities');

// Route::get('/invoice', [InformationController::class, 'invoice'])->name('admin.invoice');
// Route::get('/invoice', [InformationController::class, 'ViewinvoicePage'])->name('admin.invoice');

// Route::get('/invoice', function () {
//     return view('admin.invoice');
// });
// Route::get('/invoice1', [InformationController::class, 'invoice1']);
// Route::post('/deleteclient', [InformationController::class, 'deleteclient']);

Route::get('/downloadinvoice/{id}', [InvoiceController::class, 'showinvoice'])->name('admin.invoice');

Route::any('/showinvoice',[InvoiceController::class,'displayinvoice']);
Route::get('deleteinvoice/{id}', [InvoiceController::class, 'deleteinvoice']);
Route::any('/editinvoice/{id}', [InvoiceController::class, 'editinvoice'])->name('editinvoice');
Route::put('/updateinvoice/{id}', [InvoiceController::class, 'updateinvoice'])->name('updateinvoice');


// Route::post('/updateclient', [InformationController::class, 'updateClient']);

// Route::post('/clientstore', [InvoiceController::class, 'clientstore'])->name('client.store');
Route::get('/invoice', [InvoiceController::class, 'viewInvoice']);
Route::post('/invoice22', [InvoiceController::class, 'invoice'])->name('saveinvoice');
// Route::get('/fetch-client-data', [InformationController::class, 'fetchClientData']);
// Route::get('/fetch_client/{id}', [InformationController::class, 'fetchClient'])->name('fetch.client');
// Route::put('/clientupdate/{id}', [InformationController::class, 'updateclient']);
// Route::get('/getclient/{uid}', [InformationController::class, 'getClient']);
Route::post('/updateclient', [InformationController::class, 'updateClient']);

Route::get('/invoicee', function (){
   return view('admin.invoice') ;
});







Route::get('/invoice22', function () {
    return view('admin.2ndinvoice');
});
Route::get('/invoice', function () {
    return view('admin.invoice');
});

Route::get('/download', function () {
    return view('admin.pdf');
});
Route::get('/download2', function () {
    return view('admin.pdf2');
});
Route::get('/download3', function () {
    return view('admin.template_3');
});

Route::get('generate-pdf/{template}', [InformationController::class, 'generatePDF'])->name('generate-pdf');

Route::get('/icon', function () {
    return view('admin.abc');
});



Route::get('/download4', function () {
    return view('admin.template_4');
});

Route::get('/error', function () {
    return view('admin.error');
});

});












