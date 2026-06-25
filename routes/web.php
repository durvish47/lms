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
use App\Http\Controllers\LearnerDashboardController;
use App\Http\Controllers\TrainerDashboardController;
use App\Http\Controllers\CourseCatalogController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\GroupController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


Route::middleware([
    'auth',
    'role:superadmin'
])->group(function () {

    Route::resource(
        'organizations',
        OrganizationController::class
    );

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
});


Route::middleware([
    'auth',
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

    Route::resource(
        'groups',
        GroupController::class
    );
});


Route::middleware([
    'auth',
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

    Route::get('/topics',
        [TopicController::class, 'index']
    )->name('topics.index');

    Route::get('/topics/create',
        [TopicController::class, 'create']
    )->name('topics.create');

    Route::post('/topics',
        [TopicController::class, 'store']
    )->name('topics.store');

    Route::get('/chapters',
        [ChapterController::class, 'index']
    )->name('chapters.index');

    Route::get('/chapters/create',
        [ChapterController::class, 'create']
    )->name('chapters.create');

    Route::post('/chapters',
        [ChapterController::class, 'store']
    )->name('chapters.store');

    Route::get('/modules',
        [ModuleController::class, 'index']
    )->name('modules.index');

    Route::get('/modules/create',
        [ModuleController::class, 'create']
    )->name('modules.create');

    Route::post('/modules',
        [ModuleController::class, 'store']
    )->name('modules.store');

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

    Route::get('/quizzes',
        [QuizController::class, 'index']
    )->name('quizzes.index');

    Route::get('/quizzes/create',
        [QuizController::class, 'create']
    )->name('quizzes.create');

    Route::post('/quizzes',
        [QuizController::class, 'store']
    )->name('quizzes.store');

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
});

Route::middleware([
    'auth',
    'role:superadmin|admin|trainer|learner'
])->group(function () {

    Route::get(
        '/modules/{module}/learn',
        [ModuleController::class, 'show']
    )->name('modules.learn');

});

Route::middleware([
    'auth',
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
});

Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->isLearner()) {
        return redirect()->route('learner-dashboard');
    }

    if ($user->isTrainer()) {
        return redirect()->route('trainer-dashboard');
    }

    return view('dashboard');

})
->middleware(['auth', 'verified'])
->name('dashboard');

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
