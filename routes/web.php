<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\OrganizationAdminController;
use App\Http\Controllers\LearnerController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizQuestionController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\ModuleProgressController;
use App\Http\Controllers\ModuleMediaController;
use App\Http\Controllers\PdfContentImportController;
use App\Http\Controllers\LearnerDashboardController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationApprovalController;
use App\Http\Controllers\TrainerDashboardController;
use App\Http\Controllers\CourseCatalogController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AssignmentSubmissionController;
use App\Http\Controllers\GroupChatController;
use App\Http\Controllers\StudyAiChatController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


Route::middleware([
    'auth',
    'active',
    'role:superadmin'
])->group(function () {

    Route::resource(
        'organizations',
        OrganizationController::class
    );

    Route::get(
        '/organization-approvals',
        [OrganizationApprovalController::class, 'index']
    )->name('organization-approvals.index');

    Route::patch(
        '/organization-approvals/{organization}/approve',
        [OrganizationApprovalController::class, 'approve']
    )->name('organization-approvals.approve');

    Route::patch(
        '/organization-approvals/{organization}/reject',
        [OrganizationApprovalController::class, 'reject']
    )->name('organization-approvals.reject');

    Route::get(
        '/organization-admins',
        [OrganizationAdminController::class, 'index']
    )->name('organization-admins.index');

    Route::get(
        '/organization-admins/create',
        [OrganizationAdminController::class, 'create']
    )->name('organization-admins.create');

    Route::post(
        '/organization-admins',
        [OrganizationAdminController::class, 'store']
    )->name('organization-admins.store');

    Route::get(
        '/organization-admins/{admin}',
        [OrganizationAdminController::class, 'show']
    )->name('organization-admins.show');

    Route::get(
        '/organization-admins/{admin}/edit',
        [OrganizationAdminController::class, 'edit']
    )->name('organization-admins.edit');

    Route::patch(
        '/organization-admins/{admin}',
        [OrganizationAdminController::class, 'update']
    )->name('organization-admins.update');

    Route::patch(
        '/organization-admins/{admin}/status',
        [OrganizationAdminController::class, 'toggleStatus']
    )->name('organization-admins.status');
});


Route::middleware([
    'auth',
    'active',
    'role:superadmin|admin'
])->group(function () {

    Route::get('/trainers',
        [TrainerController::class, 'index']
    )->name('trainers.index');

    Route::get('/trainers/create',
        [TrainerController::class, 'create']
    )->name('trainers.create');

    Route::post('/trainers',
        [TrainerController::class, 'store']
    )->name('trainers.store');

    Route::get('/trainers/{trainer}',
        [TrainerController::class, 'show']
    )->name('trainers.show');

    Route::get('/trainers/{trainer}/edit',
        [TrainerController::class, 'edit']
    )->name('trainers.edit');

    Route::patch('/trainers/{trainer}',
        [TrainerController::class, 'update']
    )->name('trainers.update');

    Route::patch('/trainers/{trainer}/status',
        [TrainerController::class, 'toggleStatus']
    )->name('trainers.status');

    Route::resource(
        'groups',
        GroupController::class
    )->except(['index', 'show']);
});

Route::middleware([
    'auth',
    'active',
    'role:superadmin|admin|trainer'
])->group(function () {

    Route::get('/groups',
        [GroupController::class, 'index']
    )->name('groups.index');

    Route::get('/groups/{group}',
        [GroupController::class, 'show']
    )->name('groups.show');
});


Route::middleware([
    'auth',
    'active',
    'role:superadmin|admin|trainer'
])->group(function () {

    Route::get('/learners',
        [LearnerController::class, 'index']
    )->name('learners.index');

    Route::get('/learners/create',
        [LearnerController::class, 'create']
    )->name('learners.create');

    Route::post('/learners',
        [LearnerController::class, 'store']
    )->name('learners.store');

    Route::get('/learners/{learner}',
        [LearnerController::class, 'show']
    )->name('learners.show');

    Route::get('/learners/{learner}/edit',
        [LearnerController::class, 'edit']
    )->name('learners.edit');

    Route::patch('/learners/{learner}',
        [LearnerController::class, 'update']
    )->name('learners.update');

    Route::patch('/learners/{learner}/status',
        [LearnerController::class, 'toggleStatus']
    )->name('learners.status');

    Route::get('/topics',
        [TopicController::class, 'index']
    )->name('topics.index');

    Route::get('/topics/create',
        [TopicController::class, 'create']
    )->name('topics.create');

    Route::post('/topics',
        [TopicController::class, 'store']
    )->name('topics.store');

    Route::get('/topics/{topic}',
        [TopicController::class, 'show']
    )->name('topics.show');

    Route::get('/topics/{topic}/edit',
        [TopicController::class, 'edit']
    )->name('topics.edit');

    Route::patch('/topics/{topic}',
        [TopicController::class, 'update']
    )->name('topics.update');

    Route::patch('/topics/{topic}/publish',
        [TopicController::class, 'togglePublish']
    )->name('topics.publish');

    Route::get('/chapters',
        [ChapterController::class, 'index']
    )->name('chapters.index');

    Route::get('/chapters/create',
        [ChapterController::class, 'create']
    )->name('chapters.create');

    Route::post('/chapters',
        [ChapterController::class, 'store']
    )->name('chapters.store');

    Route::get('/chapters/{chapter}',
        [ChapterController::class, 'show']
    )->name('chapters.show');

    Route::get('/chapters/{chapter}/edit',
        [ChapterController::class, 'edit']
    )->name('chapters.edit');

    Route::patch('/chapters/{chapter}',
        [ChapterController::class, 'update']
    )->name('chapters.update');

    Route::patch('/chapters/{chapter}/publish',
        [ChapterController::class, 'togglePublish']
    )->name('chapters.publish');

    Route::get('/modules',
        [ModuleController::class, 'index']
    )->name('modules.index');

    Route::get('/modules/create',
        [ModuleController::class, 'create']
    )->name('modules.create');

    Route::post('/modules',
        [ModuleController::class, 'store']
    )->name('modules.store');

    Route::get('/modules/{module}',
        [ModuleController::class, 'manage']
    )->name('modules.show');

    Route::get('/modules/{module}/edit',
        [ModuleController::class, 'edit']
    )->name('modules.edit');

    Route::patch('/modules/{module}',
        [ModuleController::class, 'update']
    )->name('modules.update');

    Route::patch('/modules/{module}/publish',
        [ModuleController::class, 'togglePublish']
    )->name('modules.publish');

    Route::post('/module-media/documents',
        [ModuleMediaController::class, 'storeDocument']
    )->name('module-media.documents.store');

    Route::get('/content-imports/pdf', [PdfContentImportController::class, 'create'])
        ->name('content-imports.pdf.create');
    Route::post('/content-imports/pdf', [PdfContentImportController::class, 'store'])
        ->name('content-imports.pdf.store');
    Route::get('/content-imports/{contentImport}', [PdfContentImportController::class, 'show'])
        ->name('content-imports.show');

    Route::get('/skills',
        [SkillController::class, 'index']
    )->name('skills.index');

    Route::get('/skills/create',
        [SkillController::class, 'create']
    )->name('skills.create');

    Route::post('/skills',
        [SkillController::class, 'store']
    )->name('skills.store');

    Route::get('/skills/{skill}/edit',
        [SkillController::class, 'edit']
    )->name('skills.edit');

    Route::patch('/skills/{skill}',
        [SkillController::class, 'update']
    )->name('skills.update');

    Route::delete('/skills/{skill}',
        [SkillController::class, 'destroy']
    )->name('skills.destroy');

    Route::get('/questions',
        [QuestionController::class, 'index']
    )->name('questions.index');

    Route::get('/questions/create',
        [QuestionController::class, 'create']
    )->name('questions.create');

    Route::post('/questions',
        [QuestionController::class, 'store']
    )->name('questions.store');

    Route::get('/questions/{question}',
        [QuestionController::class, 'show']
    )->name('questions.show');

    Route::get('/questions/{question}/edit',
        [QuestionController::class, 'edit']
    )->name('questions.edit');

    Route::patch('/questions/{question}',
        [QuestionController::class, 'update']
    )->name('questions.update');

    Route::patch('/questions/{question}/status',
        [QuestionController::class, 'toggleStatus']
    )->name('questions.status');

    Route::get('/quizzes',
        [QuizController::class, 'index']
    )->name('quizzes.index');

    Route::get('/quizzes/create',
        [QuizController::class, 'create']
    )->name('quizzes.create');

    Route::post('/quizzes',
        [QuizController::class, 'store']
    )->name('quizzes.store');

    Route::get('/quizzes/{quiz}',
        [QuizController::class, 'show']
    )->name('quizzes.show');

    Route::get('/quizzes/{quiz}/edit',
        [QuizController::class, 'edit']
    )->name('quizzes.edit');

    Route::patch('/quizzes/{quiz}',
        [QuizController::class, 'update']
    )->name('quizzes.update');

    Route::patch('/quizzes/{quiz}/publish',
        [QuizController::class, 'togglePublish']
    )->name('quizzes.publish');

    Route::get(
        '/quizzes/{quiz}/questions',
        [QuizQuestionController::class, 'edit']
    )->name('quizzes.questions.edit');

    Route::post(
        '/quizzes/{quiz}/questions',
        [QuizQuestionController::class, 'update']
    )->name('quizzes.questions.update');

    Route::get('/enrollments',
        [EnrollmentController::class, 'index']
    )->name('enrollments.index');

    Route::get('/enrollments/create',
        [EnrollmentController::class, 'create']
    )->name('enrollments.create');

    Route::post('/enrollments',
        [EnrollmentController::class, 'store']
    )->name('enrollments.store');

    Route::get('/enrollments/{enrollment}',
        [EnrollmentController::class, 'show']
    )->name('enrollments.show');

    Route::get('/enrollments/{enrollment}/edit',
        [EnrollmentController::class, 'edit']
    )->name('enrollments.edit');

    Route::patch('/enrollments/{enrollment}',
        [EnrollmentController::class, 'update']
    )->name('enrollments.update');

    Route::resource(
        'assignments',
        AssignmentController::class
    );

    Route::patch(
        '/assignments/{assignment}/publish',
        [AssignmentController::class, 'togglePublish']
    )->name('assignments.publish');

    Route::get(
        '/assignments/{assignment}/submissions/{submission}',
        [AssignmentSubmissionController::class, 'review']
    )->name('assignments.submissions.review');

    Route::patch(
        '/assignments/{assignment}/submissions/{submission}',
        [AssignmentSubmissionController::class, 'update']
    )->name('assignments.submissions.update');

    Route::get(
        '/assignments/{assignment}/submissions/{submission}/attachments/{attachment}',
        [AssignmentSubmissionController::class, 'downloadAttachment']
    )->name('assignments.submissions.attachments.download');
});

Route::middleware([
    'auth',
    'active',
    'role:superadmin|admin|trainer|learner'
])->group(function () {

    Route::get(
        '/chats',
        [GroupChatController::class, 'index']
    )->name('chats.index');

    Route::get(
        '/chats/{group}',
        [GroupChatController::class, 'show']
    )->name('chats.show');

    Route::post(
        '/chats/{group}',
        [GroupChatController::class, 'store']
    )->name('chats.store');

});

Route::middleware([
    'auth',
    'active',
    'role:trainer|learner'
])->group(function () {
    Route::get(
        '/modules/{module}/learn',
        [ModuleController::class, 'show']
    )->name('modules.learn');
});

Route::middleware([
    'auth',
    'active',
    'role:learner'
])->group(function () {

    Route::get(
        '/my-learning',
        [ModuleProgressController::class, 'index']
    )->name('my-learning.index');

    Route::post(
        '/modules/{module}/complete',
        [ModuleProgressController::class, 'complete']
    )->name('modules.complete');

    Route::get(
        '/my-quizzes',
        [QuizAttemptController::class, 'index']
    )->name('my-quizzes.index');

    Route::get(
        '/quizzes/{quiz}/start',
        [QuizAttemptController::class, 'start']
    )->name('quizzes.start');

    Route::post(
        '/quizzes/{quiz}/submit',
        [QuizAttemptController::class, 'submit']
    )->name('quizzes.submit');

    Route::get(
        '/attempts/{attempt}/result',
        [QuizAttemptController::class, 'result']
    )->name('attempts.result');

    Route::get(
        '/topics/{topic}/learn',
        [ModuleProgressController::class, 'topic']
    )->name('topics.learn');

    Route::get(
        '/courses',
        [CourseCatalogController::class, 'index']
    )->name('courses.index');

    Route::post(
        '/courses/{topic}/enroll',
        [CourseCatalogController::class, 'enroll']
    )->name('courses.enroll');

    Route::get(
        '/topic/{topic}/completed',
        [ModuleProgressController::class, 'completed']
    )->name('topic.completed');

    Route::get(
        '/certificates',
        [CertificateController::class, 'index']
    )->name('certificates.index');

    Route::get(
        '/certificates/{certificate}',
        [CertificateController::class, 'show']
    )->name('certificates.show');

    Route::get(
        '/certificates/{certificate}/download',
        [CertificateController::class,'download']
    )->name('certificates.download');

    Route::get(
        '/verify/{certificateNumber}',
        [CertificateController::class, 'verify']
    )->name('certificates.verify');

    Route::get(
        '/my-assignments',
        [AssignmentSubmissionController::class, 'index']
    )->name('my-assignments.index');

    Route::get(
        '/my-assignments/{assignment}',
        [AssignmentSubmissionController::class, 'show']
    )->name('my-assignments.show');

    Route::get(
        '/my-assignments/{assignment}/submit',
        [AssignmentSubmissionController::class, 'create']
    )->name('my-assignments.create');

    Route::post(
        '/my-assignments/{assignment}/submit',
        [AssignmentSubmissionController::class, 'store']
    )->name('my-assignments.store');

    Route::get(
        '/study-ai',
        [StudyAiChatController::class, 'index']
    )->name('study-ai.index');

    Route::post(
        '/study-ai',
        [StudyAiChatController::class, 'store']
    )->name('study-ai.store');

    Route::delete(
        '/study-ai',
        [StudyAiChatController::class, 'clear']
    )->name('study-ai.clear');
});

Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->isLearner()) {
        return redirect()->route('learner-dashboard');
    }

    if ($user->isTrainer()) {
        return redirect()->route('trainer-dashboard');
    }

    return app(DashboardController::class)->index();

})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get(
    '/activities',
    [ActivityController::class, 'index']
)->middleware(['auth', 'active', 'role:superadmin|admin'])
->name('activities.index');

Route::get(
    '/learner-dashboard',
    [LearnerDashboardController::class, 'index']
)->middleware(['auth', 'verified'])
->name('learner-dashboard');

Route::get(
    '/trainer-dashboard',
    [TrainerDashboardController::class, 'index']
)
->middleware(['auth', 'verified'])
->name('trainer-dashboard');

require __DIR__.'/auth.php';
