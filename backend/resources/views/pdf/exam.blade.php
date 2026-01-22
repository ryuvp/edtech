<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $exam->title ?? 'Language Quiz' }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 16px; margin-top: 18px; margin-bottom: 8px; }
        h3 { font-size: 13px; margin-bottom: 6px; }
        .meta { margin-bottom: 12px; }
        .question { margin-bottom: 10px; }
        .options { margin: 6px 0 0 14px; }
        .badge { font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em; color: #555; }
        .answer-key { margin-top: 20px; }
    </style>
</head>
<body>
    <h1>{{ $exam->title ?? 'Language Quiz' }}</h1>
    <div class="meta">
        <div><span class="badge">Level</span> {{ $exam->level }}</div>
        <div><span class="badge">Topic</span> {{ $exam->topic }}</div>
        <div><span class="badge">Type</span> {{ $exam->exam_type }}</div>
    </div>

    @foreach ($sections as $section)
        <h2>{{ ucfirst($section['type']) }}</h2>
        @if (!empty($section['content']))
            <p>{{ $section['content'] }}</p>
        @endif

        @foreach ($section['questions'] as $question)
            <div class="question">
                <h3>{{ $question->sort_order }}. {{ $question->question }}</h3>
                <ol class="options" type="A">
                    @foreach ($question->options as $option)
                        <li>{{ $option->text }}</li>
                    @endforeach
                </ol>
            </div>
        @endforeach
    @endforeach

    @if ($includeAnswerKey)
        <div class="answer-key">
            <h2>Answer Key</h2>
            @foreach ($sections as $section)
                <h3>{{ ucfirst($section['type']) }}</h3>
                <ol>
                    @foreach ($section['questions'] as $question)
                        <li>
                            {{ $question->sort_order }}
                            @php
                                $answerIndex = $question->answer_index ?? 0;
                                $letter = chr(65 + $answerIndex);
                            @endphp
                            — {{ $letter }}
                        </li>
                    @endforeach
                </ol>
            @endforeach
        </div>
    @endif
</body>
</html>
