<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

// ===== Controller Imports =====
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;

// Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

// Owner
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Owner\TeacherController as OwnerTeacherController;
use App\Http\Controllers\Owner\StudentController as OwnerStudentController;
use App\Http\Controllers\Owner\ProgramController as OwnerProgramController;
use App\Http\Controllers\Owner\FinanceController as OwnerFinanceController;
use App\Http\Controllers\Owner\ReportController as OwnerReportController;
use App\Http\Controllers\Owner\SettingsController as OwnerSettingsController;
use App\Http\Controllers\Owner\ClassroomController as OwnerClassroomController; // NEW

// Teacher
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\ProgramController as TeacherProgramController;
use App\Http\Controllers\Teacher\MaterialController as TeacherMaterialController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\AssignmentBuilderController;
use App\Http\Controllers\Teacher\AssignmentImportExportController;
use App\Http\Controllers\Teacher\ScheduleController as TeacherScheduleController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Controllers\Teacher\ClassroomController as TeacherClassroomController; // ensure imported
use App\Http\Controllers\Teacher\CertificateValidationController;
use App\Http\Controllers\TeacherSignatureController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendance;

// Student
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\ProgramController as StudentProgramController;
use App\Http\Controllers\Student\MaterialController as StudentMaterialController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\ScheduleController as StudentScheduleController;
use App\Http\Controllers\Student\ScoreController as StudentScoreController;
use App\Http\Controllers\Student\ProgressController as StudentProgressController;
use App\Http\Controllers\Student\CertificateController as StudentCertificateController;
use App\Http\Controllers\Student\InvoiceController as StudentInvoiceController;
use App\Http\Controllers\PublicCertificateController;

// Parent
use App\Http\Controllers\Parent\DashboardController as ParentDashboard;
use App\Http\Controllers\Parent\ChildController;

use App\Http\Controllers\PackageController;

// =======================================================

Route::view('/', 'welcome')->name('welcome');
Route::redirect('/home', '/dashboard', 301);

// ===== Authenticated =====
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/profile/signature',  [ProfileController::class, 'updateSignature'])->name('profile.signature.update');
    Route::delete('/profile/signature', [ProfileController::class, 'destroySignature'])->name('profile.signature.destroy');

    Route::post('/profile/avatar',  [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
});

Route::get('/verify/{validation_code}', [CertificateValidationController::class, 'show'])
    ->name('certificate.verify');
Route::get('/verify/{validation_code}', [PublicCertificateController::class, 'verify'])
    ->name('certificate.verify');

// ===== Top Bar Search =====
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/search', [SearchController::class, 'index'])->name('search');
});

// ===== System Admin =====
Route::middleware(['auth', 'verified', 'role:system_admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Admin kelola Kelas
        Route::resource('classrooms', \App\Http\Controllers\Admin\ClassroomController::class)->scoped();
        Route::post('classrooms/{classroom}/members', [\App\Http\Controllers\Admin\ClassroomController::class,'addMember'])
            ->whereNumber('classroom')->name('classrooms.members.add');
        Route::delete('classrooms/{classroom}/members/{user}', [\App\Http\Controllers\Admin\ClassroomController::class,'removeMember'])
            ->whereNumber('classroom')->whereNumber('user')->name('classrooms.members.remove');

        Route::resource('tenants', TenantController::class)->scoped();
        Route::patch('tenants/{tenant}/toggle-status', [TenantController::class, 'toggleStatus'])
            ->whereNumber('tenant')->name('tenants.toggle-status');

        Route::resource('users', AdminUserController::class);
        Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->whereNumber('user')->name('users.toggle-status');

        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    });

// ===== Owner =====
Route::middleware(['auth', 'verified', 'role:owner', 'tenant.scope'])
    ->prefix('owner')->name('owner.')
    ->scopeBindings()
    ->group(function () {
        Route::get('/dashboard', [OwnerDashboard::class, 'index'])->name('dashboard');

        Route::resource('teachers', OwnerTeacherController::class)->scoped();
        Route::patch('teachers/{teacher}/toggle-status', [OwnerTeacherController::class, 'toggleStatus'])
            ->whereNumber('teacher')->name('teachers.toggle-status');

        Route::resource('students', OwnerStudentController::class)->scoped();
        Route::patch('students/{student}/toggle-status', [OwnerStudentController::class, 'toggleStatus'])
            ->whereNumber('student')->name('students.toggle-status');

        Route::resource('programs', OwnerProgramController::class)->scoped();
        Route::post('programs/bulk', [OwnerProgramController::class, 'bulk'])->name('programs.bulk');

        // NEW: Owner Kelola Kelas (bisa pilih wali kelas)
        Route::resource('classrooms', OwnerClassroomController::class)->scoped();
        Route::post('classrooms/{classroom}/members', [OwnerClassroomController::class,'addMember'])
            ->whereNumber('classroom')->name('classrooms.members.add');
        Route::delete('classrooms/{classroom}/members/{user}', [OwnerClassroomController::class,'removeMember'])
            ->whereNumber('classroom')->whereNumber('user')->name('classrooms.members.remove');

        Route::get('finances', [OwnerFinanceController::class, 'index'])->name('finances.index');
        Route::get('finances/export', [OwnerFinanceController::class, 'export'])->name('finances.export');

        Route::get('reports', [OwnerReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [OwnerReportController::class, 'export'])->name('reports.export');

        Route::get('settings', [OwnerSettingsController::class, 'index'])->name('settings.index');
        Route::patch('settings', [OwnerSettingsController::class, 'update'])->name('settings.update');
    });

// ===== Teacher =====
Route::middleware(['auth','verified','role:teacher','tenant.scope'])
    ->prefix('teacher')->name('teacher.')
    ->scopeBindings()
    ->group(function () {
        Route::get('/dashboard', [TeacherDashboard::class,'index'])->name('dashboard');

        // Programs, Materials, Assignments, Schedules (tetap)
        Route::resource('programs', TeacherProgramController::class)->scoped();

        Route::resource('materials', TeacherMaterialController::class)->scoped();
        Route::post('materials/{material}/upload', [TeacherMaterialController::class,'upload'])
            ->whereNumber('material')->name('materials.upload');

        Route::resource('assignments', TeacherAssignmentController::class)->scoped();
        Route::prefix('assignments/{assignment}')
            ->whereNumber('assignment')->name('assignments.')
            ->group(function () {
                Route::get('/submissions', [TeacherAssignmentController::class,'submissions'])->name('submissions');
                Route::get('/submissions/{submission}', [TeacherAssignmentController::class, 'showSubmission'])
                    ->whereNumber('submission')->name('submissions.show');
                Route::post('/grade', [TeacherAssignmentController::class,'grade'])->name('grade');

                Route::get('/builder', [AssignmentBuilderController::class,'edit'])->name('builder');
                Route::post('/questions', [AssignmentBuilderController::class,'storeQuestion'])->name('questions.store');
                Route::patch('/questions/{question}', [AssignmentBuilderController::class,'updateQuestion'])
                    ->whereNumber('question')->name('questions.update');
                Route::delete('/questions/{question}', [AssignmentBuilderController::class,'destroyQuestion'])
                    ->whereNumber('question')->name('questions.destroy');
                Route::post('/questions/reorder', [AssignmentBuilderController::class,'reorder'])->name('questions.reorder');
                Route::post('/autograde', [AssignmentBuilderController::class,'autoGradeAll'])->name('autograde');

                Route::get('/export/excel', [AssignmentImportExportController::class,'exportExcel'])->name('export.excel');
                Route::get('/export/word',  [AssignmentImportExportController::class,'exportWord'])->name('export.word');
                Route::get('/export/pdf',   [AssignmentImportExportController::class,'exportPdf'])->name('export.pdf');
                Route::get('/export/key',   [AssignmentImportExportController::class,'exportKey'])->name('export.key');
                Route::get('/export/template', [AssignmentImportExportController::class,'exportTemplate'])->name('export.template');
                Route::get('/export/template/{type}', [AssignmentImportExportController::class,'exportTemplateType'])
                    ->where('type', 'multiple_choice|true_false|short_answer|essay|file_upload|matching')
                    ->name('export.template.type');
                Route::post('/import', [AssignmentImportExportController::class,'importExcel'])->name('import');
                Route::post('/import/aiken', [AssignmentImportExportController::class,'importAiken'])->name('import.aiken');
            });

        // ✅ Classrooms (Kelola Kelas) — DIPISAH dari assignments (bukan nested)
        Route::resource('classrooms', TeacherClassroomController::class)->scoped();
        Route::post('classrooms/{classroom}/members', [TeacherClassroomController::class, 'addMember'])
            ->whereNumber('classroom')->name('classrooms.members.add');
        Route::delete('classrooms/{classroom}/members/{user}', [TeacherClassroomController::class, 'removeMember'])
            ->whereNumber('classroom')->whereNumber('user')->name('classrooms.members.remove');
        Route::get('teacher/classrooms/{classroom}/members',
            [\App\Http\Controllers\Teacher\ClassroomController::class, 'edit']) // atau method khusus showMembers
            ->name('teacher.classrooms.manage-members');

        // Schedules & Students (tetap)
        Route::resource('schedules', TeacherScheduleController::class)->scoped();
        Route::post('schedules/{schedule}/attendance', [TeacherScheduleController::class,'recordAttendance'])
            ->whereNumber('schedule')->name('schedules.attendance');

        Route::prefix('teacher')->name('teacher.')->middleware(['auth','verified'])->group(function () {
        Route::get('/schedules/{schedule}/attendance', [TeacherAttendance::class, 'manage'])
            ->name('attendance.manage');
        Route::post('/schedules/{schedule}/attendance', [TeacherAttendance::class, 'update'])
            ->name('attendance.update');
    });

        Route::get('students', [TeacherStudentController::class,'index'])->name('students.index');
        Route::get('students/{student}', [TeacherStudentController::class,'show'])
            ->whereNumber('student')->name('students.show');

        Route::get('reports', [TeacherReportController::class,'index'])->name('reports.index');
        Route::get('reports/export', [TeacherReportController::class,'export'])->name('reports.export');
    });

// ===== Student =====
Route::middleware(['auth','verified','role:student','tenant.scope'])
    ->prefix('student')->name('student.')
    ->scopeBindings()
    ->group(function () {

        Route::get('/dashboard', [StudentDashboard::class,'index'])->name('dashboard');

        // ===== Classrooms (NEW) =====
        Route::get('classrooms', [\App\Http\Controllers\Student\ClassroomController::class, 'index'])
            ->name('classrooms.index');
        Route::get('classrooms/{classroom}', [\App\Http\Controllers\Student\ClassroomController::class, 'show'])
            ->can('view', 'classroom')->name('classrooms.show');

        Route::get('programs', [StudentProgramController::class,'index'])->name('programs.index');
        Route::get('programs/{program}', [StudentProgramController::class,'show'])->name('programs.show');

        Route::get('materials', [StudentMaterialController::class, 'index'])->name('materials.index');
        Route::get('materials/{materialId}', [StudentMaterialController::class, 'show'])
            ->whereNumber('materialId')->name('materials.show');
        Route::post('materials/{materialId}/comment', [StudentMaterialController::class, 'comment'])
            ->whereNumber('materialId')->name('materials.comment');
        Route::patch('materials/{materialId}/comments/{comment}', [StudentMaterialController::class, 'updateComment'])
            ->whereNumber('materialId')->name('materials.comments.update');
        Route::delete('materials/{materialId}/comments/{comment}', [StudentMaterialController::class, 'destroyComment'])
            ->whereNumber('materialId')->name('materials.comments.destroy');

        Route::get('assignments', [StudentAssignmentController::class,'index'])->name('assignments.index');
        Route::get('assignments/{assignment}', [StudentAssignmentController::class,'show'])->name('assignments.show');
        Route::post('assignments/{assignment}/submit', [StudentAssignmentController::class,'submit'])->name('assignments.submit');
        Route::get('assignments/{assignment}/result', [StudentAssignmentController::class,'result'])->name('assignments.result');

        Route::get('schedules', [StudentScheduleController::class,'index'])->name('schedules.index');
        Route::post('schedules/{schedule}/book', [StudentScheduleController::class,'book'])->name('schedules.book');
        Route::delete('schedules/{schedule}/cancel', [StudentScheduleController::class,'cancel'])->name('schedules.cancel');

        Route::get('scores', [StudentScoreController::class,'index'])->name('scores.index');
        Route::get('progress', [StudentProgressController::class,'index'])->name('progress.index');

        Route::get('certificates', [StudentCertificateController::class,'index'])->name('certificates.index');
        Route::get('certificates/{certificate}/download', [StudentCertificateController::class,'download'])
            ->middleware('signed')->name('certificates.download');

        Route::get('invoices', [StudentInvoiceController::class,'index'])->name('invoices.index');
        Route::get('invoices/{invoice}', [StudentInvoiceController::class,'show'])->name('invoices.show');
    });

Route::get('/test-design', fn () => view('test'))->name('test.design');
Route::get('/package/{key}', [PackageController::class, 'show'])->name('package.detail');

require __DIR__.'/auth.php';
