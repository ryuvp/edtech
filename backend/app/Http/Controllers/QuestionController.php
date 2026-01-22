<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Question;
use Illuminate\Http\JsonResponse;

class QuestionController extends Controller
{
    public function update(UpdateQuestionRequest $request, int $id): JsonResponse
    {
        $question = Question::query()->with('exam')->findOrFail($id);
        $this->authorize('update', $question->exam);

        $question->update($request->validated());

        return response()->json([
            'question' => $question,
        ]);
    }
}
