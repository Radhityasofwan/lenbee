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
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\ImpersonationController;

// Owner
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Owner\TeacherController as OwnerTeacherController;
use App\Http\Controllers\Owner\StudentController as OwnerStudentController;
use App\Http\Controllers\Owner\ParentController as OwnerParentController;
use App\Http\Controllers\Owner\InvoiceController as OwnerInvoiceController;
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
use App\Http\Controllers\Teacher\InvoiceController as TeacherInvoiceController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Controllers\Teacher\ClassroomController as TeacherClassroomController; // ensure imported
use App\Http\Controllers\Teacher\CertificateValidationController;
use App\Http\Controllers\TeacherSignatureController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendance;
use App\Http\Controllers\Teacher\TutorialController as TeacherTutorialController;
use App\Http\Controllers\Teacher\AiGradeController as TeacherAiGradeController;
use App\Http\Controllers\Teacher\AiAssistantController as TeacherAiAssistantController;
use App\Http\Controllers\Teacher\AiQuestionController as TeacherAiQuestionController;
use App\Http\Controllers\Teacher\AiFeedbackController as TeacherAiFeedbackController;
use App\Http\Controllers\Teacher\StudentColorController as TeacherStudentColorController;
use App\Http\Controllers\Admin\AiSettingsController as AdminAiSettingsController;
use App\Http\Controllers\Admin\AppIdentityController as AdminAppIdentityController;
use App\Http\Controllers\PwaController;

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
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Student\MissionController as StudentMission;
use App\Http\Controllers\Student\AiTutorController as StudentAiTutorController;
use App\Modules\Certificate\Controllers\CertificateController as BackofficeCertificateController;
use App\Http\Controllers\Parent\DashboardController as ParentDashboard;
use App\Http\Controllers\Parent\ChildController as ParentChildController;
use App\Http\Controllers\Parent\InvoiceController as ParentInvoiceController;

// =======================================================

Route::view('/', 'welcome')->name('welcome');
Route::redirect('/home', '/dashboard', 301);

// PWA public routes
Route::get('/manifest.json', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/icons/icon-{size}.png', [PwaController::class, 'icon'])->where('size', '192|512')->name('pwa.icon');
Route::get('/offline', [PwaController::class, 'offlinePage'])->name('pwa.offline');

// Public media (storage/app/public) without symlink dependency
Route::get('media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.public');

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

// (Pastikan hanya SATU route verify publik yang aktif)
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
        Route::post('users/{user}/impersonate', [AdminUserController::class, 'impersonate'])
            ->whereNumber('user')->name('users.impersonate');
        Route::post('users/bulk', [AdminUserController::class, 'bulk'])
            ->name('users.bulk');
        Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->whereNumber('user')->name('users.toggle-status');

        Route::get('audit-logs', [AdminActivityLogController::class, 'index'])
            ->name('audit-logs.index');

        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');

        // Welcome Page Editor
        Route::prefix('welcome')->name('welcome.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\WelcomeEditorController::class, 'index'])->name('index');
            Route::get('/{section}/edit', [App\Http\Controllers\Admin\WelcomeEditorController::class, 'edit'])->name('edit');
            Route::put('/{section}', [App\Http\Controllers\Admin\WelcomeEditorController::class, 'update'])->name('update');
            Route::post('/{section}/toggle', [App\Http\Controllers\Admin\WelcomeEditorController::class, 'toggle'])->name('toggle');
            Route::post('/seed', [App\Http\Controllers\Admin\WelcomeEditorController::class, 'seed'])->name('seed');
        });

        // App Identity (PWA branding)
        Route::get('app-identity', [AdminAppIdentityController::class, 'index'])->name('app-identity.index');
        Route::put('app-identity', [AdminAppIdentityController::class, 'update'])->name('app-identity.update');
        Route::delete('app-identity/{type}', [AdminAppIdentityController::class, 'deleteLogo'])->name('app-identity.delete');
    });

// ===== Admin AI Settings =====
Route::middleware(['auth', 'verified', 'role:system_admin'])
    ->prefix('admin/ai-settings')->name('admin.ai-settings.')
    ->group(function () {
        Route::get('/', [AdminAiSettingsController::class, 'index'])->name('index');
        Route::patch('/', [AdminAiSettingsController::class, 'update'])->name('update');
        Route::post('/test', [AdminAiSettingsController::class, 'testConnection'])->name('test');
    });

// ===== Impersonation =====
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/impersonate/stop', [ImpersonationController::class, 'stop'])
        ->name('impersonate.stop');
});

// ===== Owner =====
Route::middleware(['auth', 'verified', 'role:owner,admin', 'tenant.scope'])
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

        Route::resource('parents', OwnerParentController::class)->scoped();
        Route::patch('parents/{parent}/toggle-status', [OwnerParentController::class, 'toggleStatus'])
            ->whereNumber('parent')->name('parents.toggle-status');

        Route::resource('invoices', OwnerInvoiceController::class)->scoped();
        Route::patch('invoices/{invoice}/void', [OwnerInvoiceController::class, 'void'])
            ->whereNumber('invoice')->name('invoices.void');
        Route::post('invoices/{invoice}/payments', [OwnerInvoiceController::class, 'storePayment'])
            ->whereNumber('invoice')->name('invoices.payments.store');
        Route::get('invoices/{invoice}/remind', [OwnerInvoiceController::class, 'remind'])
            ->whereNumber('invoice')->name('invoices.remind');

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

// ===== Certificates (Owner/Teacher/System Admin) =====
Route::middleware(['auth', 'verified', 'role:owner,admin,teacher,system_admin', 'tenant.scope'])
    ->prefix('certificates')->name('certificates.')
    ->scopeBindings()
    ->group(function () {
        Route::get('/', [BackofficeCertificateController::class, 'index'])->name('index');
        Route::get('create', [BackofficeCertificateController::class, 'create'])->name('create');
        Route::post('/', [BackofficeCertificateController::class, 'store'])->name('store');
        Route::post('preview-score', [BackofficeCertificateController::class, 'previewScore'])->name('preview-score');

        Route::get('{certificate}', [BackofficeCertificateController::class, 'show'])->name('show');
        Route::delete('{certificate}', [BackofficeCertificateController::class, 'destroy'])->name('destroy');
        Route::get('{certificate}/download', [BackofficeCertificateController::class, 'download'])->name('download');
        Route::post('{certificate}/regenerate', [BackofficeCertificateController::class, 'regenerate'])->name('regenerate');
    });

// ===== Teacher =====
Route::middleware(['auth','verified','role:teacher','tenant.scope'])
    ->prefix('teacher')->name('teacher.')
    ->scopeBindings()
    ->group(function () {
        Route::get('/dashboard', [TeacherDashboard::class,'index'])->name('dashboard');
        Route::get('/tutorial', [TeacherTutorialController::class,'index'])->name('tutorial');

        // Programs & Materials
        Route::resource('programs', TeacherProgramController::class)->scoped();

        Route::resource('materials', TeacherMaterialController::class)->scoped();
        Route::post('materials/{material}/upload', [TeacherMaterialController::class,'upload'])
            ->whereNumber('material')->name('materials.upload');
        Route::post('materials/{material}/reply', [TeacherMaterialController::class,'reply'])
            ->whereNumber('material')->name('materials.reply');

        // === ASSIGNMENTS (resource WAJIB agar teacher.assignments.index ada)
        Route::resource('assignments', TeacherAssignmentController::class)->scoped();

        // Tambahan fitur builder/import/export/submissions/audience per assignment
        Route::prefix('assignments/{assignment}')
            ->whereNumber('assignment')->name('assignments.')
            ->group(function () {
                // Submissions & grading
                Route::get('/submissions', [TeacherAssignmentController::class,'submissions'])->name('submissions');
                Route::get('/submissions/{submission}', [TeacherAssignmentController::class, 'showSubmission'])
                    ->whereNumber('submission')->name('submissions.show');
                Route::post('/grade', [TeacherAssignmentController::class,'grade'])->name('grade');
                Route::post('/allow-reupload', [TeacherAssignmentController::class,'allowReupload'])->name('allow-reupload');

                // Builder & Bank Soal
                Route::get('/builder', [AssignmentBuilderController::class,'edit'])->name('builder');
                Route::post('/questions', [AssignmentBuilderController::class,'storeQuestion'])->name('questions.store');
                Route::patch('/questions/{question}', [AssignmentBuilderController::class,'updateQuestion'])
                    ->whereNumber('question')->name('questions.update');
                Route::delete('/questions/{question}', [AssignmentBuilderController::class,'destroyQuestion'])
                    ->whereNumber('question')->name('questions.destroy');
                Route::post('/questions/reorder', [AssignmentBuilderController::class,'reorder'])->name('questions.reorder');
                Route::post('/autograde', [AssignmentBuilderController::class,'autoGradeAll'])->name('autograde');

                // Soal kertas — upload/hapus file soal
                Route::get('/paper', fn($assignment) => redirect()->route('teacher.assignments.builder', $assignment));
                Route::post('/paper', [AssignmentBuilderController::class,'uploadPaper'])->name('paper.upload');
                Route::delete('/paper', [AssignmentBuilderController::class,'deletePaper'])->name('paper.delete');

                // Export/Import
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

                // === NEW: Kelola Audiens
                Route::get('/audience',  [TeacherAssignmentController::class,'audienceEdit'])->name('audience.edit');
                Route::post('/audience', [TeacherAssignmentController::class,'audienceUpdate'])->name('audience.update');
            });

        // Classrooms
        Route::resource('classrooms', TeacherClassroomController::class)->scoped();
        Route::post('classrooms/{classroom}/members', [TeacherClassroomController::class, 'addMember'])
            ->whereNumber('classroom')->name('classrooms.members.add');
        Route::delete('classrooms/{classroom}/members/{user}', [TeacherClassroomController::class, 'removeMember'])
            ->whereNumber('classroom')->whereNumber('user')->name('classrooms.members.remove');
        Route::get('teacher/classrooms/{classroom}/members',
            [\App\Http\Controllers\Teacher\ClassroomController::class, 'edit'])
            ->name('teacher.classrooms.manage-members');

        // Schedules — custom routes FIRST (sebelum resource agar tidak ditangkap {schedule})
        Route::get('schedules/calendar', [TeacherScheduleController::class,'calendarView'])
            ->name('schedules.calendar');
        Route::get('schedules/export-invoices-preview', [TeacherScheduleController::class,'exportInvoicesPreview'])
            ->name('schedules.export-invoices-preview');
        Route::post('schedules/export-invoices', [TeacherScheduleController::class,'exportInvoices'])
            ->name('schedules.export-invoices');
        Route::post('schedules/{schedule}/attendance', [TeacherScheduleController::class,'recordAttendance'])
            ->whereNumber('schedule')->name('schedules.attendance');
        Route::post('schedules/{schedule}/complete', [TeacherScheduleController::class,'complete'])
            ->whereNumber('schedule')->name('schedules.complete');
        Route::post('schedules/{schedule}/invoice', [TeacherScheduleController::class,'generateInvoice'])
            ->whereNumber('schedule')->name('schedules.invoice');
        Route::post('schedules/{schedule}/reset', [TeacherScheduleController::class,'reset'])
            ->whereNumber('schedule')->name('schedules.reset');
        Route::post('schedules/{schedule}/copy', [TeacherScheduleController::class,'copy'])
            ->whereNumber('schedule')->name('schedules.copy');
        // Resource harus TERAKHIR agar tidak menangkap custom URL
        Route::resource('schedules', TeacherScheduleController::class)->scoped();

        // Teacher Invoices
        Route::get('invoices', [TeacherInvoiceController::class, 'index'])->name('invoices.index');
        Route::post('invoices', [TeacherInvoiceController::class, 'store'])->name('invoices.store');
        Route::post('invoices/merge', [TeacherInvoiceController::class, 'merge'])->name('invoices.merge');
        Route::get('invoices/{invoice}/pdf', [TeacherInvoiceController::class, 'pdf'])->whereNumber('invoice')->name('invoices.pdf');
        Route::get('invoices/{invoice}', [TeacherInvoiceController::class, 'show'])->name('invoices.show');
        Route::patch('invoices/{invoice}', [TeacherInvoiceController::class, 'update'])->name('invoices.update');
        Route::delete('invoices/{invoice}', [TeacherInvoiceController::class, 'destroy'])->name('invoices.destroy');

        Route::get('schedules/{schedule}/attendance',
            [TeacherAttendance::class, 'manage'])
            ->whereNumber('schedule')
            ->name('schedules.attendance.manage');

        Route::post('schedules/{schedule}/attendance',
            [TeacherAttendance::class, 'update'])
            ->whereNumber('schedule')
            ->name('schedules.attendance.update');

        // Students & Reports
        Route::get('students/by-program', [TeacherStudentController::class, 'byProgram'])->name('students.by-program');
        Route::resource('students', TeacherStudentController::class)->scoped();

        Route::get('reports', [TeacherReportController::class,'index'])->name('reports.index');
        Route::get('reports/export', [TeacherReportController::class,'export'])->name('reports.export');

        // Settings
        Route::get('settings/student-colors', [TeacherStudentColorController::class,'index'])->name('settings.student-colors.index');
        Route::put('settings/student-colors', [TeacherStudentColorController::class,'update'])->name('settings.student-colors.update');

        // === AI Features (rate-limited: teacher 50/hr 10/min, student 30/hr 5/min) ===
        Route::prefix('ai')->name('ai.')->group(function () {
            // AI Assistant (chat)
            Route::get('/assistant', [TeacherAiAssistantController::class, 'index'])->name('assistant');
            Route::get('/materials', [TeacherAiAssistantController::class, 'materialsByProgram'])->name('materials');
            Route::post('/chat', [TeacherAiAssistantController::class, 'chat'])
                ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])->name('chat');
            Route::get('/history', [TeacherAiAssistantController::class, 'history'])->name('history');
            Route::get('/history/{uuid}', [TeacherAiAssistantController::class, 'show'])->name('history.show');
            Route::delete('/history/{uuid}', [TeacherAiAssistantController::class, 'delete'])->name('history.delete');
            // AI Grading
            Route::post('grade/submission/{submission}', [TeacherAiGradeController::class, 'gradeSubmission'])
                ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])
                ->whereNumber('submission')->name('grade.submission');
            Route::post('grade/bulk/{assignment}', [TeacherAiGradeController::class, 'bulkGrade'])
                ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])
                ->whereNumber('assignment')->name('grade.bulk');
            Route::get('/quota', [TeacherAiGradeController::class, 'quota'])->name('quota');
            // AI Question Generator
            Route::post('/generate-questions', [TeacherAiQuestionController::class, 'generate'])
                ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])->name('generate-questions');
            Route::post('/materials/{material}/questions/save', [TeacherAiQuestionController::class, 'saveQuestions'])
                ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])
                ->whereNumber('material')->name('materials.questions.save');
            Route::get('/materials/{material}/questions', [TeacherAiQuestionController::class, 'getQuestions'])
                ->whereNumber('material')->name('materials.questions');
            Route::put('/questions/{question}', [TeacherAiQuestionController::class, 'updateQuestion'])
                ->whereNumber('question')->name('materials.questions.update');
            Route::delete('/questions/{question}', [TeacherAiQuestionController::class, 'deleteQuestion'])
                ->whereNumber('question')->name('materials.questions.delete');
            // AI Feedback Massal
            Route::post('/feedback-mass/{assignment}', [TeacherAiFeedbackController::class, 'massFeedback'])
                ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])
                ->whereNumber('assignment')->name('feedback-mass');
        });

    });

// ===== Student =====
Route::middleware(['auth','verified','role:student','tenant.scope'])
    ->prefix('student')->name('student.')
    ->scopeBindings()
    ->group(function () {

        Route::get('/dashboard', [StudentDashboard::class,'index'])->name('dashboard');

        // ===== Panduan =====
        Route::view('panduan', 'student.guide')->name('guide');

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
        Route::get('materials/{materialId}/quiz', [StudentMaterialController::class, 'quiz'])
            ->whereNumber('materialId')->name('materials.quiz');
        Route::post('materials/{materialId}/quiz', [StudentMaterialController::class, 'submitQuiz'])
            ->whereNumber('materialId')->name('materials.quiz.submit');
        Route::post('materials/{materialId}/comment', [StudentMaterialController::class, 'comment'])
            ->whereNumber('materialId')->name('materials.comment');
        Route::patch('materials/{materialId}/comments/{comment}', [StudentMaterialController::class, 'updateComment'])
            ->whereNumber('materialId')->name('materials.comments.update');
        Route::delete('materials/{materialId}/comments/{comment}', [StudentMaterialController::class, 'destroyComment'])
            ->whereNumber('materialId')->name('materials.comments.destroy');

        Route::get('assignments', [StudentAssignmentController::class,'index'])->name('assignments.index');
        Route::get('assignments/{assignment}', [StudentAssignmentController::class,'show'])->name('assignments.show');
        Route::post('assignments/{assignment}/submit', [StudentAssignmentController::class,'submit'])->name('assignments.submit');
        Route::post('assignments/{assignment}/answer-file', [StudentAssignmentController::class,'uploadAnswerFile'])->name('assignments.answer-file');
        Route::get('assignments/{assignment}/result', [StudentAssignmentController::class,'result'])->name('assignments.result');

        Route::get('schedules/calendar', [StudentScheduleController::class,'calendar'])->name('schedules.calendar');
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

        // Misi diakses dari detail kelas (tab Misi)
        Route::redirect('missions', '/student/classrooms')->name('missions.index');
        Route::get('missions/{mission}', [StudentMission::class, 'show'])->name('missions.show');

        // AI Tutor
        Route::get('ai-tutor', [StudentAiTutorController::class, 'index'])->name('ai.tutor');
        Route::get('ai-materials', [StudentAiTutorController::class, 'materialsByProgram'])->name('ai.materials');
        Route::post('ai-chat', [StudentAiTutorController::class, 'chat'])
            ->middleware([\App\Http\Middleware\ThrottleAiUsage::class])->name('ai.chat');
        Route::get('ai-history', [StudentAiTutorController::class, 'history'])->name('ai.history');
        Route::get('ai-history/{uuid}', [StudentAiTutorController::class, 'show'])->name('ai.history.show');
        Route::delete('ai-history/{uuid}', [StudentAiTutorController::class, 'delete'])->name('ai.history.delete');
        // AI Feedback dismiss
        Route::post('ai-feedback/{feedback}/dismiss', [StudentAiTutorController::class, 'dismissFeedback'])->name('ai.feedback.dismiss');
    });

// ===== Parent =====
Route::middleware(['auth','verified','role:parent','tenant.scope'])
    ->prefix('parent')->name('parent.')
    ->scopeBindings()
    ->group(function () {
        Route::get('dashboard', [ParentDashboard::class, 'index'])->name('dashboard');

        Route::get('children', [ParentChildController::class, 'index'])->name('children.index');
        Route::get('children/{student}', [ParentChildController::class, 'show'])->name('children.show');
        Route::get('children/{student}/progress', [ParentChildController::class, 'progress'])->name('children.progress');
        Route::get('children/{student}/scores', [ParentChildController::class, 'scores'])->name('children.scores');
        Route::get('children/{student}/schedules', [ParentChildController::class, 'schedules'])->name('children.schedules');

        Route::get('invoices', [ParentInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/{invoice}', [ParentInvoiceController::class, 'show'])->name('invoices.show');
    });

Route::get('/test-design', fn () => view('test'))->name('test.design');
Route::get('/package/{key}', [\App\Http\Controllers\PackageController::class, 'show'])->name('package.detail');

require __DIR__.'/auth.php';
