<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportExamRequest;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Jobs\GenerateExamJob;
use App\Models\Asset;
use App\Models\Exam;
use App\Models\GenerationRequest;
use App\Models\Question;
use App\Services\RateLimitService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExamController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $exams = Exam::query()
            ->with('assets')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'exams' => $exams,
        ]);
    }

    public function store(StoreExamRequest $request): JsonResponse
    {
        $exam = Exam::create([
            'user_id' => $request->user()->id,
            'title' => $request->input('title'),
            'topic' => $request->input('topic'),
            'level' => $request->input('level'),
            'exam_type' => $request->input('exam_type'),
            'status' => Exam::STATUS_DRAFT,
        ]);

        return response()->json([
            'exam' => $exam,
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $exam = Exam::query()->findOrFail($id);
        $this->authorize('view', $exam);

        $exam->load(['sections', 'assets']);
        $questions = Question::query()
            ->with(['options' => function ($query) {
                $query->orderBy('sort_order');
            }])
            ->where('exam_id', $exam->id)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_type');

        $sections = $exam->sections->map(function ($section) use ($questions) {
            $sectionQuestions = $questions->get($section->type, collect());

            return [
                'id' => $section->id,
                'exam_id' => $section->exam_id,
                'type' => $section->type,
                'content' => $section->content,
                'created_at' => $section->created_at,
                'updated_at' => $section->updated_at,
                'questions' => $sectionQuestions->map(function ($question) {
                    return [
                        'id' => $question->id,
                        'exam_id' => $question->exam_id,
                        'section_type' => $question->section_type,
                        'external_id' => $question->external_id,
                        'question' => $question->question,
                        'answer_index' => $question->answer_index,
                        'sort_order' => $question->sort_order,
                        'options' => $question->options->map(function ($option) {
                            return [
                                'id' => $option->id,
                                'question_id' => $option->question_id,
                                'text' => $option->text,
                                'sort_order' => $option->sort_order,
                            ];
                        })->values(),
                    ];
                })->values(),
            ];
        });

        return response()->json([
            'exam' => $exam,
            'sections' => $sections,
            'assets' => $exam->assets,
        ]);
    }

    public function update(UpdateExamRequest $request, int $id): JsonResponse
    {
        $exam = Exam::query()->findOrFail($id);
        $this->authorize('update', $exam);

        $exam->fill($request->validated());
        $exam->save();

        return response()->json([
            'exam' => $exam,
        ]);
    }

    public function generate(Request $request, int $id, RateLimitService $rateLimitService): JsonResponse
    {
        $exam = Exam::query()->findOrFail($id);
        $this->authorize('generate', $exam);

        $fingerprint = sha1(sprintf(
            '%s|%s|%s|%s',
            $exam->level,
            $exam->topic,
            $exam->exam_type,
            $exam->title ?? ''
        ));

        if (!$rateLimitService->canGenerate($request->user(), $fingerprint)) {
            return response()->json([
                'message' => 'Generation limit exceeded',
                'remaining' => $rateLimitService->remaining($request->user(), $fingerprint),
            ], 429);
        }

        if ($exam->status !== Exam::STATUS_DRAFT) {
            return response()->json([
                'message' => 'Exam is not in draft status',
            ], 409);
        }

        $exam->update([
            'status' => Exam::STATUS_GENERATING,
        ]);

        $generationRequest = GenerationRequest::query()->create([
            'exam_id' => $exam->id,
            'status' => GenerationRequest::STATUS_QUEUED,
            'prompt_version' => 'v1',
        ]);

        $rateLimitService->hit($request->user(), $fingerprint);

        GenerateExamJob::dispatch($exam->id, $generationRequest->id);

        return response()->json([
            'status' => Exam::STATUS_GENERATING,
        ]);
    }

    public function export(ExportExamRequest $request, int $id): JsonResponse
    {
        $exam = Exam::query()->findOrFail($id);
        $this->authorize('export', $exam);

        if (!in_array($exam->status, [Exam::STATUS_READY, Exam::STATUS_EDITED], true)) {
            return response()->json([
                'message' => 'Exam is not ready for export',
            ], 409);
        }

        $exam->load('sections');
        $questions = Question::query()
            ->with(['options' => function ($query) {
                $query->orderBy('sort_order');
            }])
            ->where('exam_id', $exam->id)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_type');

        $sections = $exam->sections->map(function ($section) use ($questions) {
            return [
                'id' => $section->id,
                'type' => $section->type,
                'content' => $section->content,
                'questions' => $questions->get($section->type, collect())->values(),
            ];
        });

        $includeAnswerKey = $request->boolean('include_answer_key');
        $pdf = Pdf::loadView('pdf.exam', [
            'exam' => $exam,
            'sections' => $sections,
            'includeAnswerKey' => $includeAnswerKey,
        ]);

        $fileName = sprintf('exams/%s.pdf', Str::uuid());
        Storage::disk('public')->put($fileName, $pdf->output());

        $baseUrl = rtrim(config('app.url'), '/');
        $pdfUrl = sprintf('%s/storage/%s', $baseUrl, $fileName);

        Asset::query()
            ->where('exam_id', $exam->id)
            ->where('type', Asset::TYPE_PDF)
            ->delete();

        Asset::query()->create([
            'exam_id' => $exam->id,
            'type' => Asset::TYPE_PDF,
            'url' => $pdfUrl,
            'metadata' => [
                'include_answer_key' => $includeAnswerKey,
            ],
        ]);

        $exam->update([
            'status' => Exam::STATUS_EXPORTED,
        ]);

        return response()->json([
            'pdf_url' => $pdfUrl,
        ]);
    }
}
