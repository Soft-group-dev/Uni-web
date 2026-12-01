<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\CreateNotificationController;
use App\Http\Controllers\DormitoryAppController;
use App\Http\Controllers\DormitoryController;
use App\Http\Controllers\EventRegisController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\FacultysController;
use App\Http\Controllers\GrantController;
use App\Http\Controllers\GrantSearchController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\TeacherController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Request;

Route::get('lang/{locale}', function ($locale) {
  if (in_array($locale, ['uz', 'en'])) {
    Session::put('locale', $locale);
    Log::info('Language switched', ['locale' => $locale]);
    return redirect()->back();
  }
  return redirect()->back();
})->name('lang.switch');






Route::middleware(['web', 'auth:sanctum', config('jetstream.auth_session'), 'verified', SetLocale::class])->group(function () {

  Route::get('/', [PageController::class, 'index'])->name('home');
  Route::get('/about', [PageController::class, 'about'])->name('about');
  Route::get('/events', [PageController::class, 'events'])->name('events');
  Route::get('/contact', [PageController::class, 'contact'])->name('contact');
  Route::get('/course-details/{id}', [PageController::class, 'courseDetails'])->name('course-details');
  Route::get('/cources', [PageController::class, 'courses'])->name('courses');
  Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
  Route::get('/trainers', [PageController::class, 'trainers'])->name('trainers');
  Route::get('news/page', [PageController::class, 'news'])->name('news');
  Route::get('/strater/page', [PageController::class, 'starter'])->name('page');

  Route::get('/event-registrations', [EventRegisController::class, 'index'])->name('event.registrations.index');

  Route::get('/event-registrations/create/{event}', [EventRegisController::class, 'create'])->name('event.registrations.create');

  Route::post('/events/{event}/registrations', [EventRegisController::class, 'store'])->name('event.registrations.store');

  Route::post('/event-registrations/{id}/update-status', [EventRegisController::class, 'updateStatus'])
    ->name('eventRegis.updateStatus');

  Route::get('/event-registrations/{id}', [EventRegisController::class, 'show'])->name('event.registrations.show');

  Route::get('/event-registrations/{id}/edit', [EventRegisController::class, 'edit'])->name('event.registrations.edit');

  Route::put('/event-registrations/{id}', [EventRegisController::class, 'update'])->name('event.registrations.update');

  Route::delete('/event-registrations/{id}', [EventRegisController::class, 'destroy'])->name('event.registrations.destroy');


  //grantga ariza topshirish uchun routelar
  // Route::get('/grant/app', [PageController::class, 'grant'])->name('grant');  
  Route::post('/grant/store', [GrantController::class, 'store'])->name('grant.store');
  Route::put('/grants/{grant}/status', [GrantController::class, 'updateStatus'])->name('grants.updateStatus');
  Route::delete('/grants/{id}', [GrantController::class, 'destroy'])->name('grants.destroy');
  Route::delete('/gant/all/delete', [GrantController::class, 'destroy_all'])->name('destroy.all');
  Route::post('/grant/auto-distribute', [GrantController::class, 'autoDistribute'])->name('grant.auto');
  Route::get('/grants/search', [GrantSearchController::class, 'index'])->name('grants.index');
  Route::delete('grants/delete-lang-certificate/{grant}', [GrantController::class, 'deleteLangCertificate'])->name('grant.deleteLangCertificate');
  Route::get('/grant/export', [GrantController::class, 'export'])->name('grant.export');


  Route::resource('campuses', CampusController::class);



  Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.submit');
  Route::get('contact/app', [ContactController::class, 'index'])->name('index.contact');
  Route::put('admin/contacts/{id}/status', [ContactController::class, 'updateStatus'])->name('admin.contacts.updateStatus');



  //dashboard links
  Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
  Route::get('/grant/table', [AdminController::class, 'grantTable'])->name('grantTable');
  Route::get('/grant/index', [GrantController::class, 'index'])->name('grant.index');



  //ustozlar crud

  Route::resource('ustoz', TeacherController::class);


  Route::post('/messages', [AdminController::class, 'store'])->name('messages.store');



  // Route::get('/my-apps', [PageController::class, 'myapps'])->name('apps.my');
  Route::get('/notifications', [NotificationController::class, 'showNotification'])->name('notifications.index');
  Route::get('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.read');
  Route::get('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
  Route::delete('/destroy/all/notifications', [PageController::class, 'clearAll'])->name('clearAll');




  Route::get('/notifications/index', [CreateNotificationController::class, 'index'])->name('admin.notification');
  Route::get('/notifications/create', [CreateNotificationController::class, 'create'])->name('admin.notification.create');
  Route::post('/notifications/store', [CreateNotificationController::class, 'store'])->name('admin.notification.store');
  Route::get('/notifications/edit/{id}', [CreateNotificationController::class, 'edit'])->name('admin.notification.edit');
  Route::post('/notifications/update/{id}', [CreateNotificationController::class, 'update'])->name('admin.notification.update');
  Route::get('/notifications/delete/{id}', [CreateNotificationController::class, 'destroy'])->name('admin.notification.destroy');
  Route::get('admin/notifications/read/{id}', [NotificationController::class, 'markRead'])->name('admin.read');



  Route::resource('news', NewsController::class);

  Route::resource('users', PermissionController::class);


  Route::get('/search', function (Request $request) {
    $query = $request->input('q');

    $posts = Post::search($query)->get();

    return view('search', compact('posts', 'query'));



  });

  Route::get('/courses/index', [CoursesController::class, 'index'])->name('courses.index');
  Route::get('/courses/create', [CoursesController::class, 'create'])->name('courses.create');
  Route::post('/courses', [CoursesController::class, 'store'])->name('courses.store');
  Route::get('/courses/{id}', [CoursesController::class, 'show'])->name('courses.show');
  Route::get('/courses/{id}/edit', [CoursesController::class, 'edit'])->name('courses.edit');
  Route::put('/courses/{id}', [CoursesController::class, 'update'])->name('courses.update');
  Route::delete('/courses/{id}', [CoursesController::class, 'destroy'])->name('courses.destroy');



  Route::get('/faculties', [MajorController::class, 'index'])->name('faculties.index');
  Route::get('/faculties/create', [MajorController::class, 'create'])->name('faculties.create');
  Route::post('/faculties', [MajorController::class, 'store'])->name('faculties.store');
  Route::get('/faculties/{faculty}/edit', [MajorController::class, 'edit'])->name('faculties.edit');
  Route::get('/faculties/{faculty}/show', [MajorController::class, 'show'])->name('faculties.show');
  Route::put('/faculties/{faculty}', [MajorController::class, 'update'])->name('faculties.update');
  Route::delete('/faculties/{faculty}', [MajorController::class, 'destroy'])->name('faculties.destroy');
 


  Route::get('/events/admin', [EventsController::class, 'index'])->name('events.index');
  Route::get('/events/create', [EventsController::class, 'create'])->name('events.create');
  Route::post('/events', [EventsController::class, 'store'])->name('events.store');
  Route::get('/events/show/{id}', [EventsController::class, 'show'])->name('events.show');
  Route::get('/events/search', [EventsController::class, 'search'])->name('events.search');


  Route::get('/events/{event}/edit', [EventsController::class, 'edit'])->name('events.edit');
  Route::put('/events/{event}', [EventsController::class, 'update'])->name('events.update');
  Route::delete('/events/{event}', [EventsController::class, 'destroy'])->name('events.destroy');
  Route::put('/grants/step-update/{id}', [GrantController::class, 'stepUpdate'])->name('grants.stepUpdate');



  Route::get('/dormitories', [DormitoryController::class, 'index'])->name('dormitory.index');
  Route::get('/dormitories/create', [DormitoryController::class, 'create'])->name('dormitory.create');
  Route::post('/dormitories', [DormitoryController::class, 'store'])->name('dormitory.store');
  Route::get('/dormitories/{dormitory}/edit', [DormitoryController::class, 'edit'])->name('dormitory.edit');
  Route::put('/dormitories/{dormitory}', [DormitoryController::class, 'update'])->name('dormitory.update');
  Route::delete('/dormitories/{dormitory}', [DormitoryController::class, 'destroy'])->name('dormitory.destroy');

  Route::get('students/life', [PageController::class, 'dormitory'])->name('students.life');

  // Student taraf
  Route::post('/applications/store', [DormitoryAppController::class, 'store'])->name('applications.store');

  // Admin taraf
  Route::get('/dormitory/app/admin', [DormitoryAppController::class, 'dormitoryApp'])->name('dormitory.app');
  Route::get('/admin/applications', [DormitoryAppController::class, 'index'])->name('applications.index');
  Route::put('/admin/applications/{id}/status', [DormitoryAppController::class, 'updateStatus'])->name('applications.updateStatus');


  Route::get('/academic-calendar', [PageController::class, 'academicCalendar'])->name('academic_calendar');
  Route::get('/payment-structure', [PageController::class, 'paymentStructure'])->name('payment_structure');
  Route::get('/academic-programs', [PageController::class, 'academicPrograms'])->name('academic_programs');
  Route::get('/academic-login', [PageController::class, 'academicLogin'])->name('academic_login');
  Route::get('/lhcc-booking', [PageController::class, 'lhccBooking'])->name('lhcc_booking');
  Route::get('/academic-docs-request', [PageController::class, 'academicDocsRequest'])->name('academic_docs_request');
  Route::get('/research-awards', [PageController::class, 'researchAwards'])->name('research_awards');

  Route::get('/administration-director', [PageController::class, 'director'])->name('director');
  Route::get('/administration-rector', [PageController::class, 'rector'])->name('rector');
  Route::get('/administration-vice-rectors', [PageController::class, 'viceRectors'])->name('vice_rectors');
  Route::get('/administration-deans', [PageController::class, 'deans'])->name('deans');
  Route::get('/administration-department-head', [PageController::class, 'departmentHead'])->name('department_head');
  Route::get('/administration-professors', [PageController::class, 'professors'])->name('professors');
  Route::get('/administration-all-teachers', [PageController::class, 'allTeachers'])->name('all_teachers');
  Route::get('/administration-registrar-office', [PageController::class, 'registrarOffice'])->name('registrar_office');

  Route::get('/students-premium-club', [PageController::class, 'premiumClub'])->name('premium_club');
  Route::get('/buildings-locations', [PageController::class, 'locations'])->name('locations');
  Route::get('/buildings-faculties', [PageController::class, 'faculties'])->name('faculties');
  Route::get('/buildings-faq', [PageController::class, 'faq'])->name('faq');
  Route::get('/buildings-student-residence', [PageController::class, 'studentResidence'])->name('student_residence');
  Route::get('/buildings-temporary-apartments', [PageController::class, 'temporaryApartments'])->name('temporary_apartments');
  Route::get('/buildings-sports', [PageController::class, 'sports'])->name('sports');

  Route::get('/decanats-decanat', [PageController::class, 'decanat'])->name('decanat');
  Route::get('/decanats-master-admission', [PageController::class, 'masterAdmission'])->name('master_admission');
  Route::get('/decanats-phd-admission', [PageController::class, 'phdAdmission'])->name('phd_admission');
  Route::get('/decanats-bachelor-admission', [PageController::class, 'bachelorAdmission'])->name('bachelor_admission');

  Route::get('/resources-resources', [PageController::class, 'resources'])->name('resources');
  Route::get('/resources-library', [PageController::class, 'library'])->name('library');
  Route::get('/resources-alumni', [PageController::class, 'alumni'])->name('alumni');
  Route::get('/resources-health-service', [PageController::class, 'healthService'])->name('health_service');
  Route::get('/resources-internal-committees', [PageController::class, 'internalCommittees'])->name('internal_committees');
  Route::get('/resources-administration', [PageController::class, 'administration'])->name('administration');
  Route::get('/resources-initiatives-funds', [PageController::class, 'initiativesFunds'])->name('initiatives_funds');
  Route::get('/resources-grants-awards', [PageController::class, 'grantsAwards'])->name('grants_awards');

  Route::get('facultys', [FacultysController::class, 'index'])->name('facultys.index');
  Route::get('facultys/create', [FacultysController::class, 'create'])->name('facultys.create');
  Route::post('facultys', [FacultysController::class, 'store'])->name('facultys.store');
  Route::get('facultys/{faculty}/edit', [FacultysController::class, 'edit'])->name('facultys.edit');
  Route::put('facultys/{faculty}', [FacultysController::class, 'update'])->name('facultys.update');
  Route::delete('facultys/{faculty}', [FacultysController::class, 'destroy'])->name('facultys.destroy');





});
