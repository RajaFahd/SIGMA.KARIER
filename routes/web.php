<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\HonorController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\MentorshipController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::get('/', [AdminController::class, 'indexHomepage'])->name('index');


Route::get('/signin', [UserController::class, 'showSignIn'])->name('login');
Route::post('/signin', [UserController::class, 'createSignIn']);

//KHUSUS ADMIN
Route::get('/signup/private/kodenuklirkhususdeveloper193^_+_99w8eq87dhkcnhovdwd', [UserController::class, 'showSignUpPrivate'])->name('signupPrivate');
Route::post('/signup/private/admin', [UserController::class, 'createSignUpPrivate']);

//SELAIN ADMIN
Route::get('/signup', [UserController::class, 'showSignUp'])->name('signup');
Route::post('/signup', [UserController::class, 'createSignUp']);

Route::post('/signout', [UserController::class, 'signOut'])->name('signout');

Route::middleware('guest')->group(function () {
    // Form forgot password
    Route::get('/forgot-password', [UserController::class, 'showForgotPasswordForm'])->name('password.request');
    // Kirim email reset password
    Route::post('/forgot-password', [UserController::class, 'sendResetLinkEmail'])->name('password.email');
    // Form reset password
    Route::get('/reset-password/{token}', [UserController::class, 'showResetPasswordForm'])->name('password.reset');
    // Proses update password
    Route::post('/reset-password', [UserController::class, 'resetPassword'])->name('password.update');
});
// // Hanya untuk development/testing
// if (app()->environment('local')) {
//     Route::get('/reset-password-test', function () {
//         return view('log.reset', ['token' => 'tes-token-123']);
//     });
// }
// // Hanya untuk development/testing
// if (app()->environment('local')) {
//     Route::get('student/{id}/profile/create', function () {
//         return view('student.profile.create', ['id' => '30']);
//     });
// }

//ADMIN
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
//HOME
    Route::get('{id}/home', [AdminController::class, 'showHome'])->name('home');
//MANAGE BANNER
    Route::post('{id}/manage-banner', [AdminController::class, 'storeManageBanner'])->name('homepage.store');
    Route::put('{id}/manage-banner/{id_homepage}', [AdminController::class, 'updateManageBanner'])->name('homepage.update');
    Route::delete('{id}/manage-banner/{id_homepage}', [AdminController::class, 'destroyManageBanner'])->name('homepage.delete');
//MANAGE STUDENT
    Route::get('{id}/manage-student', [AdminController::class, 'indexManageStudent'])->name('students.index');
    Route::get('{id}/manage-student/{id_student}', [AdminController::class, 'showManageStudent'])->name('students.show');
    Route::patch('{id}/manage-student/{id_student}/toggle-membership', [AdminController::class, 'toggleMembership'])->name('students.toggleMembership');
    Route::delete('{id}/manage-student/{id_student}', [AdminController::class, 'destroyManageStudent'])->name('students.destroy');
//MANAGE MENTOR
    Route::get('{id}/manage-mentor', [AdminController::class, 'indexManageMentor'])->name('mentors.index');
    Route::get('{id}/manage-mentor/{id_mentor}', [AdminController::class, 'showManageMentor'])->name('mentors.show');
    Route::patch('{id}/manage-mentor/{id_mentor}/toggle-status', [AdminController::class, 'toggleStatusManageMentor'])->name('mentors.toggleStatus');
    Route::delete('{id}/manage-mentor/{id_mentor}', [AdminController::class, 'destroyManageMentor'])->name('mentors.destroy');
//MANAGE COMPANY
    Route::get('{id}/manage-company', [AdminController::class, 'indexManageCompany'])->name('companies.index');
    Route::get('{id}/manage-company/{id_company}', [AdminController::class, 'showManageCompany'])->name('companies.show');
    Route::patch('{id}/manage-company/{id_company}/toggle-status', [AdminController::class, 'toggleStatusManageCompany'])->name('companies.toggleStatus');
    Route::delete('{id}/manage-company/{id_company}', [AdminController::class, 'destroyManageCompany'])->name('companies.destroy');
//MANAGE JOB
    Route::get('{id}/manage-job', [AdminController::class, 'indexManageJob'])->name('jobs.index');
    Route::get('{id}/manage-job/{id_job}', [AdminController::class, 'showManageJob'])->name('jobs.show');
    Route::patch('{id}/manage-job/{id_job}/toggle-status', [AdminController::class, 'toggleStatusManageJob'])->name('jobs.toggleStatus');
    Route::delete('{id}/manage-job/{id_job}', [AdminController::class, 'destroyManageJob'])->name('jobs.destroy');
// MANAGE CLASS
    Route::get('{id}/manage-class', [AdminController::class, 'indexManageClass'])->name('classes.index');
    Route::get('{id}/manage-class/create', [AdminController::class, 'createManageClass'])->name('classes.create');
    Route::post('{id}/manage-class', [AdminController::class, 'storeManageClass'])->name('classes.store');
    Route::get('{id}/manage-class/edit/{id_class}', [AdminController::class, 'editManageClass'])->name('classes.edit');
    Route::put('{id}/manage-class/update/{id_class}', [AdminController::class, 'updateManageClass'])->name('classes.update');
    Route::delete('{id}/manage-class/destroy/{id_class}', [AdminController::class, 'destroyManageClass'])->name('classes.destroy');
//MANAGE PAYMENT
    Route::get('{id}/manage-payment', [AdminController::class, 'indexManagePayment'])->name('payment.index');
    Route::patch('{id}/manage-payment/status/{id_payment}', [AdminController::class, 'updatePaymentStatus'])->name('payment.updateStatus');
    Route::patch('{id}/manage-payment/date/{id_payment}', [AdminController::class, 'updatePaymentDate'])->name('payment.updateDate');
    Route::delete('{id}/manage-payment/{id_payment}', [AdminController::class, 'destroyPayment'])->name('payment.destroy');
    Route::delete('{id}/manage-payment/history/{id_history}', [AdminController::class, 'destroyHistory'])->name('payment.history.destroy');
// MANAGE HONOR
    Route::get('{id}/manage-honor', [AdminController::class, 'indexManageHonor'])->name('honors.index');
    Route::get('{id}/manage-honor/create', [AdminController::class, 'createManageHonor'])->name('honors.create');
    Route::post('{id}/manage-honor', [AdminController::class, 'storeManageHonor'])->name('honors.store');
    Route::get('{id}/manage-honor/edit/{id_honor}', [AdminController::class, 'editManageHonor'])->name('honors.edit');
    Route::put('{id}/manage-honor/update/{id_honor}', [AdminController::class, 'updateManageHonor'])->name('honors.update');
    Route::delete('{id}/manage-honor/destroy/{id_honor}', [AdminController::class, 'destroyManageHonor'])->name('honors.destroy');
//MANAGE MENTORSHIP
    Route::get('{id}/manage-mentorship', [AdminController::class, 'indexManageMentorship'])->name('mentorships.index');
    Route::get('{id}/manage-mentorship/{id_mentorship}', [AdminController::class, 'showManageMentorship'])->name('mentorships.show');
    Route::patch('{id}/manage-mentorship/{id_mentorship}/toggle-status', [AdminController::class, 'toggleStatusManageMentorship'])->name('mentorships.toggleStatus');
    Route::delete('{id}/manage-mentorship/{id_mentorship}', [AdminController::class, 'destroyManageMentorship'])->name('mentorships.destroy');
    Route::post('{id}/manage-mentorship/{id_mentorship}/student', [AdminController::class, 'storeOrUpdateStudent'])->name('mentorships.student.store');
// MANAGE CART
    Route::get('{id}/manage-cart', [AdminController::class, 'showCart'])->name('cart.show');
    Route::delete('{id}/manage-cart/{item}/{id_student}', [AdminController::class, 'destroyCart'])->name('cart.destroy');
    Route::delete('{id}/manage-cart/bulk-delete', [AdminController::class, 'bulkDelete'])->name('cart.bulkDelete');
// MANAGE ADMIN
    Route::get('{id}/manage-admin', [AdminController::class, 'showAdmin'])->name('admin.show');
    Route::delete('{id}/manage-admin/{id_admin}', [AdminController::class, 'destroyAdmin'])->name('admin.destroy');
});


//company
Route::prefix('company')->name('companies.')->middleware('auth')->group(function () {
//HOME
    Route::get('{id}/home', [CompanyController::class, 'showHome'])->name('showHome');
//CONNECTION
    Route::get('{id}/connection', [CompanyController::class, 'showConnection'])->name('showConnection');
    Route::post('{id}/connection/{studentId}',[CompanyController::class, 'createConnection'])->name('createConnection');
    Route::get('{id}/connection/{studentId}', [CompanyController::class, 'showDetailConnection'])->name('showDetail');
// VACANCY
    Route::get('{id}/vacancy', [CompanyController::class, 'showVacancy'])->name('showVacancy');
    Route::get('{id}/vacancy/create', [CompanyController::class, 'createVacancy'])->name('createVacancy');
    Route::post('{id}/vacancy/store', [CompanyController::class, 'storeVacancy'])->name('storeVacancy');
    Route::get('{id}/vacancy/edit/{id_job}', [CompanyController::class, 'editVacancy'])->name('editVacancy');
    Route::put('{id}/vacancy/update/{id_job}', [CompanyController::class, 'updateVacancy'])->name('updateVacancy');
    Route::delete('{id}/vacancy/destroy/{id_job}', [CompanyController::class, 'destroyVacancy'])->name('destroyVacancy');
//APPLICATION
    Route::get('{id}/application', [CompanyController::class, 'showApplication'])->name('showApplication');
    Route::put('{id}/application/{id_application}/status', [CompanyController::class, 'updateApplication'])->name('updateApplication');

//PROFILE
    Route::get('{id}/profile', [CompanyController::class, 'showProfile'])->name('showProfile');
    Route::get('{id}/profile/create', [CompanyController::class, 'createCompanyProfile'])->name('createProfile');
    Route::post('{id}/profile/store', [CompanyController::class, 'storeCompanyProfile'])->name('storeProfile');
    Route::get('{id}/profile/edit', [CompanyController::class, 'editCompanyProfile'])->name('editProfile');
    Route::put('{id}/profile/update', [CompanyController::class, 'updateCompanyProfile'])->name('updateProfile');
    Route::get('{id}/profile/connection', [CompanyController::class, 'showConnectionProfile'])->name('profileConnection');
    Route::patch('{id}/profile/connection/{connection}', [CompanyController::class, 'acceptConnectionProfile'])->name('acceptConnection');
    Route::delete('{id}/profile/connections/{connection}', [CompanyController::class, 'destroyConnectionProfile'])->name('destroyConnection');
});

//student
Route::prefix('student')->name('students.')->middleware('auth')->group(function () {
//HOME
    Route::get('{id}/home', [StudentController::class, 'showHome'])->name('showHome');
    Route::get('{id}/jobs/{id_job}', [StudentController::class, 'showJobDetail'])->name('showJobDetail');
    Route::post('{id}/jobs/{id_job}/apply', [StudentController::class, 'applyJob'])->name('applyJob');
    Route::delete('{id}/jobs/destroy/{id_job}', [StudentController::class, 'destroyJob'])->name('destroyJob');
//MENTORSHIP
    Route::get('{id}/mentorship', [StudentController::class, 'showMentorship'])->name('showMentorship');
    Route::get('{id}/mentorship/{id_mentor}', [StudentController::class, 'showDetailMentor'])->name('showDetailMentor');
//CONNECTION
    Route::get('{id}/connection',[StudentController::class, 'showConnection'])->name('showConnection');
    Route::post('{id}/connection/{companyId}',[StudentController::class, 'createConnection'])->name('createConnection');
    Route::get('{id}/connection/{id_company}', [StudentController::class, 'showDetailCompany'])->name('showDetailCompany');
//Class
    Route::get('{id}/class', [StudentController::class, 'showClass'])->name('showClass');
    Route::get('{id}/class/{id_class}', [StudentController::class, 'showDetailClass'])->name('showDetailClass');
//Cart
    Route::get('{id}/cart', [StudentController::class, 'showCart'])->name('showCart');
    Route::post('{id}/cart/add', [StudentController::class, 'addCart'])->name('addCart');
    Route::delete('{id}/cart/destroy/{id_cart}', [StudentController::class, 'destroyCart'])->name('destroyCart');
//Payment
    Route::get('{id}/payment', [StudentController::class, 'showPayment'])->name('showPayment');
    Route::post('{id}/payment/create', [StudentController::class, 'createPayment'])->name('createPayment');
    Route::put('{id}/payment/method/{id_payment}', [StudentController::class, 'updatePaymentMethod'])->name('updatePaymentMethod');
    Route::delete('{id}/payment/{id_payment}', [StudentController::class, 'destroyPayment'])->name('destroyPayment');
    Route::delete('{id}/history/{id_history}', [StudentController::class, 'destroyHistory'])->name('destroyHistory');
//PROFILE
    Route::get('{id}/profile', [StudentController::class, 'showProfile'])->name('showProfile');
    Route::get('{id}/profile/create', [StudentController::class, 'createStudentProfile'])->name('createProfile');
    Route::post('{id}/profile/store', [StudentController::class, 'storeStudentProfile'])->name('storeProfile');
    Route::get('{id}/profile/edit', [StudentController::class, 'editStudentProfile'])->name('editProfile');
    Route::put('{id}/profile/update', [StudentController::class, 'updateStudentProfile'])->name('updateProfile');
    Route::get('{id}/profile/apply', [StudentController::class, 'showApply'])->name('profileApply');
    Route::get('{id}/profile/mentorship', [StudentController::class, 'showMentorshipProfile'])->name('profileMentorship');
    Route::get('{id}/profile/connection', [StudentController::class, 'showConnectionProfile'])->name('profileConnection');
    Route::patch('{id}/profile/connection/{connection}', [StudentController::class, 'acceptConnectionProfile'])->name('acceptConnection');
    Route::delete('{id}/profile/connections/{connection}', [StudentController::class, 'destroyConnectionProfile'])->name('destroyConnection');
});

//mentor
Route::prefix('mentor')->name('mentors.')->middleware('auth')->group(function () {
//HOME
    Route::get('{id}/home', [MentorController::class, 'showHome'])->name('showHome');
//MENTORSHIP
    Route::get('{id}/mentorship', [MentorController::class, 'showMentorship'])->name('showMentorship');
    Route::get('{id}/mentorship/detail/{id_mentorship}', [MentorController::class, 'showDetailMentorship'])->name('showDetailMentorship');
    Route::get('{id}/mentorship/create', [MentorController::class, 'createMentorship'])->name('createMentorship');
    Route::post('{id}/mentorship/store', [MentorController::class, 'storeMentorship'])->name('storeMentorship');
    Route::get('{id}/mentorship/edit/{id_mentorship}', [MentorController::class, 'editMentorship'])->name('editMentorship');
    Route::put('{id}/mentorship/update/{id_mentorship}', [MentorController::class, 'updateMentorship'])->name('updateMentorship');
    Route::delete('{id}/mentorship/destroy/{id_mentorship}', [MentorController::class, 'destroyMentorship'])->name('destroyMentorship');
//CALENDAR
    Route::get('{id}/class',[MentorController::class, 'showClass'])->name('showClass');
//HONOR
    Route::get('{id}/honor', [MentorController::class, 'showHonor'])->name('showHonor');
//PROFILE
    Route::get('{id}/profile', [MentorController::class, 'showProfile'])->name('showProfile');
    Route::get('{id}/profile/create', [MentorController::class, 'createMentorProfile'])->name('createProfile');
    Route::post('{id}/profile/store', [MentorController::class, 'storeMentorProfile'])->name('storeProfile');
    Route::get('{id}/profile/edit', [MentorController::class, 'editMentorProfile'])->name('editProfile');
    Route::put('{id}/profile/update', [MentorController::class, 'updateMentorProfile'])->name('updateProfile');
});