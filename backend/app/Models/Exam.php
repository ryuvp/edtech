<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_GENERATING = 'generating';
    public const STATUS_READY = 'ready';
    public const STATUS_EDITED = 'edited';
    public const STATUS_EXPORTED = 'exported';

    protected $fillable = [
        'user_id',
        'title',
        'topic',
        'level',
        'exam_type',
        'status',
    ];

    public function sections()
    {
        return $this->hasMany(ExamSection::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function generationRequests()
    {
        return $this->hasMany(GenerationRequest::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
