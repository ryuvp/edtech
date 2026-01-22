<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    public const TYPE_AUDIO = 'audio';
    public const TYPE_PDF = 'pdf';

    protected $fillable = [
        'exam_id',
        'type',
        'url',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
