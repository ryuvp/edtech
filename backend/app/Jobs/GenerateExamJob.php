<?php

namespace App\Jobs;

use App\Models\Exam;
use App\Models\Asset;
use App\Models\ExamSection;
use App\Models\GenerationRequest;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class GenerateExamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $examId,
        public int $generationRequestId
    ) {
    }

    public function handle(): void
    {
        $exam = Exam::query()->find($this->examId);
        $generationRequest = GenerationRequest::query()->find($this->generationRequestId);

        if (!$exam || !$generationRequest) {
            return;
        }

        $generationRequest->update([
            'status' => GenerationRequest::STATUS_RUNNING,
        ]);

        $start = microtime(true);

        try {
            $response = Http::timeout(30)->post(
                rtrim(config('services.ai_service.url'), '/') . '/generate-exam',
                [
                    'level' => $exam->level,
                    'topic' => $exam->topic,
                    'exam_type' => $exam->exam_type,
                    'prompt_version' => 'v1',
                ]
            );

            if (!$response->successful()) {
                throw new \RuntimeException('AI service error: ' . $response->status());
            }

            $payload = $response->json();
            $listeningScript = $payload['listening']['script'] ?? '';

            $ttsResponse = Http::timeout(30)->post(
                rtrim(config('services.ai_service.url'), '/') . '/generate-tts',
                [
                    'text' => $listeningScript,
                    'voice' => 'default',
                    'format' => 'mp3',
                ]
            );

            if (!$ttsResponse->successful()) {
                throw new \RuntimeException('TTS service error: ' . $ttsResponse->status());
            }

            $ttsPayload = $ttsResponse->json();

            DB::transaction(function () use ($exam, $payload, $ttsPayload) {
                ExamSection::query()->where('exam_id', $exam->id)->delete();
                Question::query()->where('exam_id', $exam->id)->delete();
                Asset::query()->where('exam_id', $exam->id)->where('type', Asset::TYPE_AUDIO)->delete();

                ExamSection::query()->create([
                    'exam_id' => $exam->id,
                    'type' => ExamSection::TYPE_READING,
                    'content' => $payload['reading']['passage'] ?? null,
                ]);

                ExamSection::query()->create([
                    'exam_id' => $exam->id,
                    'type' => ExamSection::TYPE_GRAMMAR,
                    'content' => null,
                ]);

                ExamSection::query()->create([
                    'exam_id' => $exam->id,
                    'type' => ExamSection::TYPE_LISTENING,
                    'content' => $payload['listening']['script'] ?? null,
                ]);

                $this->persistQuestions($exam->id, ExamSection::TYPE_READING, $payload['reading']['questions'] ?? []);
                $this->persistQuestions($exam->id, ExamSection::TYPE_GRAMMAR, $payload['grammar']['questions'] ?? []);
                $this->persistQuestions($exam->id, ExamSection::TYPE_LISTENING, $payload['listening']['questions'] ?? []);

                Asset::query()->create([
                    'exam_id' => $exam->id,
                    'type' => Asset::TYPE_AUDIO,
                    'url' => $ttsPayload['audio_url'] ?? '',
                    'metadata' => [
                        'voice' => 'default',
                        'duration_sec' => $ttsPayload['duration_sec'] ?? null,
                    ],
                ]);
            });

            $generationRequest->update([
                'status' => GenerationRequest::STATUS_SUCCEEDED,
                'latency_ms' => (int) round((microtime(true) - $start) * 1000),
                'raw_response_json' => $payload,
                'tokens_used' => $payload['meta']['tokens_used'] ?? null,
                'cost_estimate' => $payload['meta']['cost_estimate'] ?? null,
            ]);

            $exam->update([
                'status' => Exam::STATUS_READY,
            ]);
        } catch (Throwable $exception) {
            $generationRequest->update([
                'status' => GenerationRequest::STATUS_FAILED,
                'latency_ms' => (int) round((microtime(true) - $start) * 1000),
                'error_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    private function persistQuestions(int $examId, string $sectionType, array $questions): void
    {
        foreach ($questions as $index => $question) {
            $record = Question::query()->create([
                'exam_id' => $examId,
                'section_type' => $sectionType,
                'external_id' => $question['id'] ?? null,
                'question' => $question['question'] ?? '',
                'answer_index' => $question['answer_index'] ?? 0,
                'sort_order' => $index + 1,
            ]);

            foreach (($question['options'] ?? []) as $optionIndex => $optionText) {
                Option::query()->create([
                    'question_id' => $record->id,
                    'text' => $optionText,
                    'sort_order' => $optionIndex,
                ]);
            }
        }
    }
}
