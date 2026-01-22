<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOptionRequest;
use App\Models\Option;
use Illuminate\Http\JsonResponse;

class OptionController extends Controller
{
    public function update(UpdateOptionRequest $request, int $id): JsonResponse
    {
        $option = Option::query()->with('question.exam')->findOrFail($id);
        $this->authorize('update', $option->question->exam);

        $option->update($request->validated());

        return response()->json([
            'option' => $option,
        ]);
    }
}
