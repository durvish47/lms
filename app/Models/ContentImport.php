<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentImport extends Model
{
    protected $fillable = ['user_id', 'stored_path', 'original_name', 'status', 'progress_percentage', 'progress_message', 'error', 'topic_id', 'counts'];

    protected function casts(): array
    {
        return ['counts' => 'array'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
