<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSection extends Model
{
    use HasFactory;

    public const TYPE_READING = 'reading';
    public const TYPE_GRAMMAR = 'grammar';
    public const TYPE_LISTENING = 'listening';

    protected $fillable = [
        'exam_id',
        'type',
        'content',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
