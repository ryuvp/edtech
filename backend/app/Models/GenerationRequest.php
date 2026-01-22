<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GenerationRequest extends Model
{
    use HasFactory;

    public const STATUS_QUEUED = 'queued';
    public const STATUS_RUNNING = 'running';
    public const STATUS_SUCCEEDED = 'succeeded';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'exam_id',
        'status',
        'prompt_version',
        'latency_ms',
        'raw_response_json',
        'tokens_used',
        'cost_estimate',
        'error_message',
    ];

    protected $casts = [
        'raw_response_json' => 'array',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
