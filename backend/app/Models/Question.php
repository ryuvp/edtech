<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    public const SECTION_READING = 'reading';
    public const SECTION_GRAMMAR = 'grammar';
    public const SECTION_LISTENING = 'listening';

    protected $fillable = [
        'exam_id',
        'section_type',
        'external_id',
        'question',
        'answer_index',
        'sort_order',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
