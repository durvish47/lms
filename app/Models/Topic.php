<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Module;

class Topic extends Model
{
    protected $fillable = [
        'title',
        'description',
        'organization_id',
        'created_by',
        'is_published',
        'allow_self_enrollment',
        'final_assessment_quiz_id',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('sort_order')->orderBy('id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function finalAssessmentQuiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'final_assessment_quiz_id');
    }

    public function publishBlockingReasons(): Collection
    {
        $reasons = collect();

        $chapters = $this->relationLoaded('chapters')
            ? $this->chapters
            : null;

        $hasChapters = $chapters
            ? $chapters->isNotEmpty()
            : $this->chapters()->exists();

        if (! $hasChapters) {
            $reasons->push('Add at least 1 chapter.');
        }

        $hasModules = $chapters
            ? $chapters->contains(function ($chapter) {
                if ($chapter->relationLoaded('modules')) {
                    return $chapter->modules->isNotEmpty();
                }

                return $chapter->modules()->exists();
            })
            : Module::query()
                ->whereHas('chapter', fn ($query) => $query->where('topic_id', $this->id))
                ->exists();

        if (! $hasModules) {
            $reasons->push('Add at least 1 module.');
        }

        $finalAssessmentQuiz = $this->relationLoaded('finalAssessmentQuiz')
            ? $this->finalAssessmentQuiz
            : $this->finalAssessmentQuiz()->first();

        if (! $finalAssessmentQuiz) {
            $reasons->push('Assign a final assessment quiz.');
        } elseif ($finalAssessmentQuiz->topic_id !== $this->id) {
            $reasons->push('Assign a final assessment quiz from this topic.');
        } elseif ($finalAssessmentQuiz->chapter_id !== null) {
            $reasons->push('Choose a topic-level quiz as the final assessment.');
        } else {
            $questionTypes = $finalAssessmentQuiz->questions()
                ->distinct()
                ->pluck('question_type');

            if ($questionTypes->isEmpty()) {
                $reasons->push('Add MCQ questions to the final assessment quiz.');
            } elseif ($questionTypes->contains(fn ($questionType) => ! in_array($questionType, ['mcq', 'multiple_choice'], true))) {
                $reasons->push('Remove non-MCQ questions from the final assessment quiz.');
            }
        }

        return $reasons;
    }

    public function canBePublished(): bool
    {
        return $this->publishBlockingReasons()->isEmpty();
    }
}
