<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->enum('section_type', ['reading', 'grammar', 'listening']);
            $table->string('external_id')->nullable();
            $table->text('question');
            $table->unsignedSmallInteger('answer_index');
            $table->integer('sort_order');
            $table->timestamps();

            $table->index('exam_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
