<?php

use App\Http\Controllers\Admin\AdmissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BedController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\DoctorScheduleController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\HospitalDashboardController;
use App\Http\Controllers\Admin\HospitalServiceController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PatientAppointmentController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\SubmissionController as SiteSubmissionController;
use App\Http\Controllers\Admin\WebsiteContentController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Admin\MedicalRecordController;
use App\Http\Controllers\HomeContentController;
use App\Http\Controllers\SiteDoctorController;
use App\Http\Controllers\SiteHomeController;
use App\Http\Controllers\AppointmentRequestController;
use App\Http\Controllers\SiteAppointmentController;
use App\Http\Controllers\Site\PatientAuthController;

// Route::get('/', [HomeController::class, 'home'])->name('site.home');

// Public Website Home Page
Route::get('/', [SiteHomeController::class, 'index'])->name('site.home');

Route::redirect('/medinova/appointment', '/appointment', 301);
Route::redirect('/about.html', '/medinova/about', 301);
Route::redirect('/contact.html', '/medinova/contact', 301);
Route::redirect('/services.html', '/medinova/services', 301);

// Public Doctor Directory
Route::get('/our-doctors', [SiteDoctorController::class, 'index'])->name('site.doctors');
Route::redirect('/appointment.html', '/appointment', 301);

// -------------------------------------------------------------------------
// Patient (Frontend) Authentication Routes
// -------------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login',    [PatientAuthController::class, 'showLogin'])->name('patient.login');
    Route::post('/login',   [PatientAuthController::class, 'login'])->name('patient.login.post');
    Route::get('/register', [PatientAuthController::class, 'showRegister'])->name('patient.register');
    Route::post('/register',[PatientAuthController::class, 'register'])->name('patient.register.post');
});

// Authenticated patient routes
Route::middleware('auth')->group(function () {
    Route::post('/logout',          [PatientAuthController::class, 'logout'])->name('patient.logout');
    Route::get('/account/settings', [PatientAuthController::class, 'showSettings'])->name('patient.settings');
    Route::put('/account/settings', [PatientAuthController::class, 'updateSettings'])->name('patient.settings.update');
});

// -------------------------------------------------------------------------
// Public Appointment Routes (require patient login)
// -------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/appointment', [SiteAppointmentController::class, 'create'])->name('site.appointment');
    Route::post('/appointment', [SiteAppointmentController::class, 'store'])
        ->middleware('throttle:5,1')->name('site.appointment.store');
});
// Slot lookup is public (AJAX, no personal data)
Route::get('/appointment/slots', [SiteAppointmentController::class, 'slots'])
    ->middleware('throttle:60,1')->name('site.appointment.slots');

Route::middleware(['auth', 'can:access admin panel', 'can:content.manage'])
    ->prefix('home-content')
    ->name('home-content.')
    ->group(function () {
        Route::get('/', [HomeContentController::class, 'index'])->name('index');
        Route::get('{section}/edit', [HomeContentController::class, 'edit'])->name('edit');
        Route::put('{section}', [HomeContentController::class, 'update'])->name('update');
        Route::patch('{section}/visibility', [HomeContentController::class, 'toggle'])->name('visibility');
        Route::delete('{section}/reset', [HomeContentController::class, 'reset'])->name('reset');
    });

Route::prefix('medinova')
    ->name('site.')
    ->controller(App\Http\Controllers\Site\HomeController::class)
    ->group(function () {

        Route::get('/about', 'aboutIndex')->name('about');
        // Route::get('/appointment', 'appointmentIndex')->name('appointment');
        Route::get('/contact', 'contactIndex')->name('contact');
        Route::get('/departments', 'departmentsIndex')->name('departments');
        Route::get('/doctors', 'doctorsIndex')->name('medinova.doctors');
        Route::get('/faq', 'faqIndex')->name('faq');
        Route::get('/gallery', 'galleryIndex')->name('gallery');
        Route::get('/privacy', 'privacyIndex')->name('privacy');
        Route::get('/services', 'servicesIndex')->name('services');
        Route::get('/terms', 'termsIndex')->name('terms');
        Route::get('/testimonial', 'testimonialIndex')->name('testimonial');
    });

// Route::post('/appointment', [SiteSubmissionController::class, 'appointment'])->name('site.appointment.store');
Route::post('/contact', [SiteSubmissionController::class, 'contact'])->name('site.contact.store');


Route::get('admin/login', [AuthController::class, 'LoginIndex'])->middleware('guest')->name('admin.login');
Route::get('admin/register', [AuthController::class, 'RegisterIndex'])->middleware('guest')->name('admin.register');
Route::post('admin/login/post', [AuthController::class, 'login'])->middleware('guest')->name('admin.login.post');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::post('admin/register', [AuthController::class, 'register'])->middleware('guest')->name('admin.register.post');
Route::get('/admin/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
    ->middleware('guest')
    ->name('password.request');
Route::post('/admin/forgot-password', [AuthController::class, 'forgotPassword'])
    ->middleware('guest')
    ->name('admin.forgot.password');
// Route::post('/admin/reset-password', [AuthController::class, 'resetPassword'])
//     ->name('admin.reset.password');
Route::get('/admin/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])
    ->middleware('guest')
    ->name('password.reset');
Route::post('/admin/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('admin.password.update');

Route::middleware(['auth', 'can:access admin panel'])->group(function () {

    // ---------- Online appointment requests ----------
    Route::prefix('appointment-requests')->name('appointment-requests.')->group(function () {
        Route::get('/', [AppointmentRequestController::class, 'index'])->name('index');
        Route::get('{appointmentRequest}', [AppointmentRequestController::class, 'show'])->name('show');
        Route::post('{appointmentRequest}/confirm', [AppointmentRequestController::class, 'confirm'])->name('confirm');
        Route::post('{appointmentRequest}/reject', [AppointmentRequestController::class, 'reject'])->name('reject');
        Route::delete('{appointmentRequest}', [AppointmentRequestController::class, 'destroy'])->name('destroy');
    });

    // ---------- Patients (each action needs its own permission) ----------
    // create/store must be declared BEFORE index/show so /patients/create is not read as {patient}
    Route::resource('patients', PatientController::class)
        ->only(['create', 'store'])->middleware('can:patients.create');

    Route::resource('patients', PatientController::class)
        ->only(['index', 'show'])->middleware('can:patients.view');

    Route::resource('patients', PatientController::class)
        ->only(['edit', 'update'])->middleware('can:patients.update');

    Route::resource('patients', PatientController::class)
        ->only(['destroy'])->middleware('can:patients.delete');

    // ---------- Patient history (authorization is enforced by MedicalRecordPolicy) ----------
    Route::prefix('patients/{patient}/history')->name('patients.history.')->group(function () {
        Route::get('/', [MedicalRecordController::class, 'index'])->name('index');
        Route::get('create', [MedicalRecordController::class, 'create'])->name('create');
        Route::post('/', [MedicalRecordController::class, 'store'])->name('store');
        Route::get('{record}/edit', [MedicalRecordController::class, 'edit'])->name('edit');
        Route::put('{record}', [MedicalRecordController::class, 'update'])->name('update');
    });

    // ---------- Departments ----------
    Route::resource('departments', DepartmentController::class)
        ->only(['index'])->middleware('can:departments.view');
    Route::resource('departments', DepartmentController::class)
        ->only(['store'])->middleware('can:departments.create');
    Route::resource('departments', DepartmentController::class)
        ->only(['edit', 'update'])->middleware('can:departments.update');
    Route::resource('departments', DepartmentController::class)
        ->only(['destroy'])->middleware('can:departments.delete');

    // ---------- Specializations ----------
    Route::resource('specializations', SpecializationController::class)
        ->only(['index'])->middleware('can:specializations.view');
    Route::resource('specializations', SpecializationController::class)
        ->only(['store'])->middleware('can:specializations.create');
    Route::resource('specializations', SpecializationController::class)
        ->only(['edit', 'update'])->middleware('can:specializations.update');
    Route::resource('specializations', SpecializationController::class)
        ->only(['destroy'])->middleware('can:specializations.delete');

    // ---------- Doctors ----------
    // create/store first, so /doctors/create is not read as {doctor}
    Route::resource('doctors', DoctorController::class)
        ->only(['create', 'store'])->middleware('can:doctors.create');
    Route::resource('doctors', DoctorController::class)
        ->only(['index', 'show'])->middleware('can:doctors.view');
    Route::resource('doctors', DoctorController::class)
        ->only(['edit', 'update'])->middleware('can:doctors.update');
    Route::resource('doctors', DoctorController::class)
        ->only(['destroy'])->middleware('can:doctors.delete');

    // ---------- Doctor availability (schedule + leaves) ----------
    Route::prefix('doctors/{doctor}/schedule')
        ->name('doctors.schedule.')
        ->middleware('can:doctor-schedules.manage')
        ->group(function () {
            Route::get('/', [DoctorScheduleController::class, 'index'])->name('index');
            Route::post('/', [DoctorScheduleController::class, 'store'])->name('store');
            Route::delete('{schedule}', [DoctorScheduleController::class, 'destroy'])->name('destroy');

            Route::post('leaves', [DoctorScheduleController::class, 'storeLeave'])->name('leaves.store');
            Route::delete('leaves/{leave}', [DoctorScheduleController::class, 'destroyLeave'])->name('leaves.destroy');
        });

    Route::prefix('patient-appointments')->name('patient-appointments.')->group(function () {
        Route::get('/', [PatientAppointmentController::class, 'index'])->name('index');
        Route::get('create', [PatientAppointmentController::class, 'create'])->name('create');
        Route::get('slots', [PatientAppointmentController::class, 'slots'])->name('slots'); // JSON, must stay above {appointment}
        Route::post('/', [PatientAppointmentController::class, 'store'])->name('store');

        Route::get('{appointment}', [PatientAppointmentController::class, 'show'])->name('show');
        Route::get('{appointment}/edit', [PatientAppointmentController::class, 'edit'])->name('edit');
        Route::put('{appointment}', [PatientAppointmentController::class, 'update'])->name('update');
        Route::patch('{appointment}/status', [PatientAppointmentController::class, 'updateStatus'])->name('status');
    });

    // ---------- Hospital services ----------
    Route::resource('hospital-services', HospitalServiceController::class)
        ->only(['index'])->middleware('can:hospital-services.view');
    Route::resource('hospital-services', HospitalServiceController::class)
        ->only(['store'])->middleware('can:hospital-services.create');
    Route::resource('hospital-services', HospitalServiceController::class)
        ->only(['edit', 'update'])->middleware('can:hospital-services.update');
    Route::resource('hospital-services', HospitalServiceController::class)
        ->only(['destroy'])->middleware('can:hospital-services.delete');

    // ---------- Room types ----------
    Route::resource('room-types', RoomTypeController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])->middleware('can:room-types.manage');

    // ---------- Rooms (create/store first, so /rooms/create is not read as {room}) ----------
    Route::resource('rooms', RoomController::class)
        ->only(['create', 'store'])->middleware('can:rooms.create');
    Route::resource('rooms', RoomController::class)
        ->only(['index', 'show'])->middleware('can:rooms.view');
    Route::resource('rooms', RoomController::class)
        ->only(['edit', 'update'])->middleware('can:rooms.update');
    Route::resource('rooms', RoomController::class)
        ->only(['destroy'])->middleware('can:rooms.delete');

    // ---------- Beds (managed from the room page) ----------
    Route::prefix('rooms/{room}/beds')
        ->name('rooms.beds.')
        ->middleware('can:beds.manage')
        ->group(function () {
            Route::post('/', [BedController::class, 'store'])->name('store');
            Route::patch('{bed}/status', [BedController::class, 'updateStatus'])->name('status');
            Route::delete('{bed}', [BedController::class, 'destroy'])->name('destroy');
        });
    // create must stay above {admission}
    Route::get('admissions/create', [AdmissionController::class, 'create'])
        ->middleware('can:admissions.create')->name('admissions.create');
    Route::post('admissions', [AdmissionController::class, 'store'])
        ->middleware('can:admissions.create')->name('admissions.store');

    Route::get('admissions', [AdmissionController::class, 'index'])
        ->middleware('can:admissions.view')->name('admissions.index');
    Route::get('admissions/{admission}', [AdmissionController::class, 'show'])
        ->middleware('can:admissions.view')->name('admissions.show');
    Route::get('admissions/{admission}/summary', [AdmissionController::class, 'summary'])
        ->middleware('can:admissions.view')->name('admissions.summary');

    // details + bed transfer
    Route::put('admissions/{admission}', [AdmissionController::class, 'update'])
        ->middleware('can:admissions.update')->name('admissions.update');
    Route::post('admissions/{admission}/transfer', [AdmissionController::class, 'transfer'])
        ->middleware('can:admissions.update')->name('admissions.transfer');

    // discharge has its own permission (usually doctors only)
    Route::post('admissions/{admission}/discharge', [AdmissionController::class, 'discharge'])
        ->middleware('can:admissions.discharge')->name('admissions.discharge');

    // create/store first, so /staff/create is not read as {staff}
    Route::resource('staff', StaffController::class)
        ->only(['create', 'store'])->middleware('can:staff.create');
    Route::resource('staff', StaffController::class)
        ->only(['index', 'show'])->middleware('can:staff.view');
    Route::resource('staff', StaffController::class)
        ->only(['edit', 'update'])->middleware('can:staff.update');
    Route::resource('staff', StaffController::class)
        ->only(['destroy'])->middleware('can:staff.delete');

    Route::patch('staff/{staff}/password', [StaffController::class, 'resetPassword'])
        ->middleware('can:staff.reset-password')->name('staff.password');

    // create must stay above {invoice}
    Route::get('invoices/create', [InvoiceController::class, 'create'])
        ->middleware('can:invoices.create')->name('invoices.create');
    Route::post('invoices', [InvoiceController::class, 'store'])
        ->middleware('can:invoices.create')->name('invoices.store');

    Route::get('invoices', [InvoiceController::class, 'index'])
        ->middleware('can:invoices.view')->name('invoices.index');
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])
        ->middleware('can:invoices.view')->name('invoices.show');
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])
        ->middleware('can:invoices.view')->name('invoices.print');
    Route::get('payments/{payment}/receipt', [InvoiceController::class, 'receipt'])
        ->middleware('can:invoices.view')->name('payments.receipt');

    // draft editing + issuing
    Route::get('invoices/{invoice}/edit', [InvoiceController::class, 'edit'])
        ->middleware('can:invoices.update')->name('invoices.edit');
    Route::put('invoices/{invoice}', [InvoiceController::class, 'update'])
        ->middleware('can:invoices.update')->name('invoices.update');
    Route::post('invoices/{invoice}/issue', [InvoiceController::class, 'issue'])
        ->middleware('can:invoices.update')->name('invoices.issue');

    Route::post('invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])
        ->middleware('can:invoices.cancel')->name('invoices.cancel');

    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'storePayment'])
        ->middleware('can:payments.create')->name('invoices.payments.store');

    Route::get('hospital-dashboard', [HospitalDashboardController::class, 'index'])
        ->middleware('can:dashboard.view')->name('hospital-dashboard');
});


Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'index'])->middleware('permission:dashboard.view')->name('admin.index');
    Route::get('/change-password', [AuthController::class, 'updatePasswordIndex'])->name('password.change');
    Route::post('/change-password/post', [AuthController::class, 'updatePassword'])->name('password.change.post');
    // slider routes 
    // Route::get('/slider/index', [App\Http\Controllers\Admin\HomeController::class, 'sliderIndex'])->middleware('permission:sliders.view')->name('admin.slider.index');
    // Route::get('/slider/create', [App\Http\Controllers\Admin\HomeController::class, 'sliderCreate'])->middleware('permission:sliders.create')->name('admin.slider.create');
    // Route::post('/slider/store', [App\Http\Controllers\Admin\HomeController::class, 'sliderStore'])->middleware('permission:sliders.create')->name('admin.slider.store');
    // Route::get('/slider/edit/{id}', [App\Http\Controllers\Admin\HomeController::class, 'sliderEdit'])->middleware('permission:sliders.update')->name('admin.slider.edit');
    // Route::post('/slider/update/{id}', [App\Http\Controllers\Admin\HomeController::class, 'sliderUpdate'])->middleware('permission:sliders.update')->name('admin.slider.update');
    // Route::post('/slider/delete/{id}', [App\Http\Controllers\Admin\HomeController::class, 'sliderDelete'])->middleware('permission:sliders.delete')->name('admin.slider.delete');
    Route::get('/settings', [SettingsController::class, 'index'])->middleware('permission:settings.view')->name('admin.settings');
    Route::post('/settings/store', [SettingsController::class, 'update'])->middleware('permission:settings.update')->name('admin.settings.post');

    // hero section reoutes 
    Route::resource('hero', HeroSectionController::class)
        ->parameters(['hero' => 'hero']);
    // All 7 routes, including 'show' (patient profile)
    // Route::resource('patients', PatientController::class);



    // Route::get('/career', [App\Http\Controllers\Admin\HomeController::class, 'careerIndex'])
    //     ->middleware('permission:careers.view')
    //     ->name('admin.career');
    // Route::delete('/career/{id}', [App\Http\Controllers\Admin\HomeController::class, 'careerDestroy'])
    //     ->middleware('permission:careers.delete')
    //     ->name('admin.career.destroy');
    // Route::get('/Enquiry', [App\Http\Controllers\Admin\HomeController::class, 'enquiryIndex'])
    //     ->middleware('permission:enquiries.view')
    //     ->name('admin.enquiry');
    // Route::delete('/enquiry/{id}', [App\Http\Controllers\Admin\HomeController::class, 'enquiryDestroy'])
    //     ->middleware('permission:enquiries.delete')
    //     ->name('admin.enquiry.destroy');
    // Route::get('/Contact', [App\Http\Controllers\Admin\HomeController::class, 'contactIndex'])
    //     ->middleware('permission:contacts.view')
    //     ->name('admin.contact');
    // Route::delete('/contact/{id}', [App\Http\Controllers\Admin\HomeController::class, 'contactDestroy'])
    //     ->middleware('permission:contacts.delete')
    //     ->name('admin.contact.destroy');
    // $clientRoutes = Route::resource('clients', App\Http\Controllers\Admin\ClientController::class)
    //     ->names('admin.clients');
    // $clientRoutes->middlewareFor(['index', 'show'], 'permission:clients.view');
    // $clientRoutes->middlewareFor(['create', 'store'], 'permission:clients.create');
    // $clientRoutes->middlewareFor(['edit', 'update'], 'permission:clients.update');
    // $clientRoutes->middlewareFor('destroy', 'permission:clients.delete');

    // $projectRoutes = Route::resource('projects', App\Http\Controllers\Admin\ProjectController::class);
    // $projectRoutes->middlewareFor(['index', 'show'], 'permission:projects.view');
    // $projectRoutes->middlewareFor(['create', 'store'], 'permission:projects.create');
    // $projectRoutes->middlewareFor(['edit', 'update'], 'permission:projects.update');
    // $projectRoutes->middlewareFor('destroy', 'permission:projects.delete');
    // Route::prefix('content')->name('admin.content.')->middleware('permission:content.manage')->group(function () {
    //     Route::get('/', [WebsiteContentController::class, 'index'])->name('index');
    //     Route::get('/create', [WebsiteContentController::class, 'create'])->name('create');
    //     Route::post('/', [WebsiteContentController::class, 'store'])->name('store');
    //     Route::get('/{item}/edit', [WebsiteContentController::class, 'edit'])->name('edit');
    //     Route::put('/{item}', [WebsiteContentController::class, 'update'])->name('update');
    //     Route::patch('/{item}/toggle', [WebsiteContentController::class, 'toggle'])->name('toggle');
    //     Route::delete('/{item}', [WebsiteContentController::class, 'destroy'])->name('destroy');
    // });
    // Route::get('/appointments', [AdminSubmissionController::class, 'appointments'])->middleware('permission:appointments.view')->name('admin.appointments.index');
    // Route::put('/appointments/{appointment}', [AdminSubmissionController::class, 'updateAppointment'])->middleware('permission:appointments.update')->name('admin.appointments.update');
    // Route::delete('/appointments/{appointment}', [AdminSubmissionController::class, 'destroyAppointment'])->middleware('permission:appointments.delete')->name('admin.appointments.destroy');
    // Route::get('/messages', [AdminSubmissionController::class, 'contacts'])->middleware('permission:messages.view')->name('admin.messages.index');
    // Route::put('/messages/{contact}', [AdminSubmissionController::class, 'updateContact'])->middleware('permission:messages.update')->name('admin.messages.update');
    // Route::delete('/messages/{contact}', [AdminSubmissionController::class, 'destroyContact'])->middleware('permission:messages.delete')->name('admin.messages.destroy');
});
