<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->string('topic');
            $table->enum('level', ['A1', 'A2', 'B1']);
            $table->enum('exam_type', ['practice', 'evaluation']);
            $table->enum('status', ['draft', 'generating', 'ready', 'edited', 'exported'])->default('draft');
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
