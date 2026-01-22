<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['queued', 'running', 'succeeded', 'failed']);
            $table->string('prompt_version');
            $table->integer('latency_ms')->nullable();
            $table->json('raw_response_json')->nullable();
            $table->integer('tokens_used')->nullable();
            $table->decimal('cost_estimate', 10, 4)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('exam_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generation_requests');
    }
};
