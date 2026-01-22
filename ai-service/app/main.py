import json
import os
import time
from pathlib import Path
from uuid import uuid4

from fastapi import FastAPI, HTTPException
from fastapi.staticfiles import StaticFiles
from openai import APIConnectionError, APIError, APITimeoutError, OpenAI, RateLimitError
from pydantic import BaseModel, Field, conint, conlist, ValidationError

from app.core.services.llm_client import RealLLMClient, StaticMockLLMClient
from app.core.settings import LLMSettings

app = FastAPI()
app.mount("/static", StaticFiles(directory="app/public"), name="static")


class GenerateExamRequest(BaseModel):
    level: str = Field(..., pattern=r"^(A1|A2|B1)$")
    topic: str
    exam_type: str = Field(..., pattern=r"^(practice|evaluation)$")
    prompt_version: str


class ExamMeta(BaseModel):
    language: str = Field("en", pattern=r"^en$")
    level: str = Field(..., pattern=r"^(A1|A2|B1)$")
    topic: str
    exam_type: str = Field(..., pattern=r"^(practice|evaluation)$")
    version: str = Field("v1", pattern=r"^v1$")


class MCQQuestion(BaseModel):
    id: str
    question: str
    options: conlist(str, min_length=4, max_length=4)
    answer_index: conint(ge=0, le=3)


class ReadingSection(BaseModel):
    passage: str
    questions: conlist(MCQQuestion, min_length=5, max_length=5)


class GrammarSection(BaseModel):
    questions: conlist(MCQQuestion, min_length=5, max_length=5)


class ListeningSection(BaseModel):
    script: str
    questions: conlist(MCQQuestion, min_length=3, max_length=3)


class ExamContract(BaseModel):
    meta: ExamMeta
    reading: ReadingSection
    grammar: GrammarSection
    listening: ListeningSection


class GenerateTTSRequest(BaseModel):
    text: str
    voice: str = "default"
    format: str = Field("mp3", pattern=r"^mp3$")


class GenerateTTSResponse(BaseModel):
    audio_url: str
    duration_sec: float


@app.get("/health")
def health():
    return {"status": "ok"}


def load_prompt_files(version: str) -> str:
    base_path = Path(__file__).parent / "core" / "prompts" / version
    prompt_path = base_path / "exam_prompt.md"
    constraints_path = base_path / "exam_constraints.md"

    if not prompt_path.exists() or not constraints_path.exists():
        raise FileNotFoundError(f"Prompt files missing for version {version}")

    prompt = prompt_path.read_text(encoding="utf-8").strip()
    constraints = constraints_path.read_text(encoding="utf-8").strip()
    return f"{prompt}\n\n{constraints}"


def build_prompt(payload: GenerateExamRequest) -> str:
    prompt_body = load_prompt_files(payload.prompt_version)
    schema = ExamContract.model_json_schema()

    return (
        f"{prompt_body}\n\n"
        "Return ONLY valid JSON. No markdown. No explanations.\n\n"
        f"Requested:\n- level: {payload.level}\n- topic: {payload.topic}\n- exam_type: {payload.exam_type}\n\n"
        f"JSON Schema (v1):\n{json.dumps(schema, indent=2)}\n"
    )


def build_mock_exam(payload: GenerateExamRequest) -> dict:
    reading_questions = [
        {
            "id": f"r{i}",
            "question": f"Reading question {i} about {payload.topic}.",
            "options": [
                f"Option A{i}",
                f"Option B{i}",
                f"Option C{i}",
                f"Option D{i}",
            ],
            "answer_index": 0,
        }
        for i in range(1, 6)
    ]

    grammar_questions = [
        {
            "id": f"g{i}",
            "question": f"Choose the correct option for grammar item {i}.",
            "options": [
                f"Option A{i}",
                f"Option B{i}",
                f"Option C{i}",
                f"Option D{i}",
            ],
            "answer_index": 1,
        }
        for i in range(1, 6)
    ]

    listening_questions = [
        {
            "id": f"l{i}",
            "question": f"Listening question {i}.",
            "options": [
                f"Option A{i}",
                f"Option B{i}",
                f"Option C{i}",
                f"Option D{i}",
            ],
            "answer_index": 2,
        }
        for i in range(1, 4)
    ]

    return {
        "meta": {
            "language": "en",
            "level": payload.level,
            "topic": payload.topic,
            "exam_type": payload.exam_type,
            "version": "v1",
        },
        "reading": {
            "passage": f"A short passage about {payload.topic}.",
            "questions": reading_questions,
        },
        "grammar": {
            "questions": grammar_questions,
        },
        "listening": {
            "script": f"A short listening script about {payload.topic}.",
            "questions": listening_questions,
        },
    }


@app.post("/generate-exam", response_model=ExamContract)
def generate_exam(payload: GenerateExamRequest):
    settings = LLMSettings()
    provider = settings.provider.lower()
    start = time.perf_counter()

    if provider != "mock" and not settings.api_key:
        raise HTTPException(status_code=500, detail="LLM provider configured but API key missing")

    try:
        prompt = build_prompt(payload)
    except FileNotFoundError as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc

    if provider == "mock":
        client = StaticMockLLMClient(lambda: build_mock_exam(payload))
    else:
        client = RealLLMClient(settings)

    try:
        raw = client.generate(prompt)
        data = json.loads(raw)
        validated = ExamContract.model_validate(data)
    except ValidationError as exc:
        elapsed = int((time.perf_counter() - start) * 1000)
        print(
            "generate_exam "
            f"provider={provider} model={settings.model} prompt_version={payload.prompt_version} "
            f"latency_ms={elapsed} error=validation"
        )
        raise HTTPException(status_code=422, detail=exc.errors()) from exc
    except json.JSONDecodeError as exc:
        elapsed = int((time.perf_counter() - start) * 1000)
        print(
            "generate_exam "
            f"provider={provider} model={settings.model} prompt_version={payload.prompt_version} "
            f"latency_ms={elapsed} error=json_decode"
        )
        raise HTTPException(status_code=422, detail="Invalid JSON from LLM") from exc
    except Exception as exc:  # noqa: BLE001
        elapsed = int((time.perf_counter() - start) * 1000)
        print(
            "generate_exam "
            f"provider={provider} model={settings.model} prompt_version={payload.prompt_version} "
            f"latency_ms={elapsed} error={exc}"
        )
        raise HTTPException(status_code=500, detail=str(exc)) from exc

    elapsed = int((time.perf_counter() - start) * 1000)
    tokens_used = None
    if provider != "mock" and getattr(client, "last_usage", None):
        tokens_used = client.last_usage.get("total_tokens")

    print(
        "generate_exam "
        f"provider={provider} model={settings.model} prompt_version={payload.prompt_version} "
        f"latency_ms={elapsed} tokens_used={tokens_used}"
    )

    return validated


@app.post("/generate-tts", response_model=GenerateTTSResponse)
def generate_tts(payload: GenerateTTSRequest):
    api_key = os.getenv("OPENAI_API_KEY", "") or os.getenv("LLM_API_KEY", "")
    if not api_key:
        print("generate_tts error=missing_api_key")
        raise HTTPException(status_code=500, detail="OPENAI_API_KEY is missing")

    estimated_duration = max(1.0, len(payload.text.split()) / 2.5)
    output_dir = Path("app/public/audio")
    output_dir.mkdir(parents=True, exist_ok=True)
    filename = f"listening_{uuid4()}.mp3"
    output_path = output_dir / filename

    client = OpenAI(api_key=api_key, timeout=30)
    voice = payload.voice if payload.voice and payload.voice != "default" else "alloy"

    try:
        response = client.audio.speech.create(
            model="gpt-4o-mini-tts",
            voice=voice,
            input=payload.text,
        )
        audio_bytes = response.read()
        output_path.write_bytes(audio_bytes)
    except (RateLimitError, APIConnectionError, APITimeoutError, APIError) as exc:
        print(f"generate_tts error=provider_error detail={exc} fallback=mock")
        fallback_name = "listening_mock.mp3"
        fallback_path = output_dir / fallback_name
        if not fallback_path.exists():
            fallback_path.write_bytes(b"")
        audio_url = f"http://localhost:8000/static/audio/{fallback_name}"
        return GenerateTTSResponse(
            audio_url=audio_url,
            duration_sec=estimated_duration,
        )
    except Exception as exc:  # noqa: BLE001
        print(f"generate_tts error=unexpected detail={exc} fallback=mock")
        fallback_name = "listening_mock.mp3"
        fallback_path = output_dir / fallback_name
        if not fallback_path.exists():
            fallback_path.write_bytes(b"")
        audio_url = f"http://localhost:8000/static/audio/{fallback_name}"
        return GenerateTTSResponse(
            audio_url=audio_url,
            duration_sec=estimated_duration,
        )

    audio_url = f"http://localhost:8000/static/audio/{filename}"

    return GenerateTTSResponse(
        audio_url=audio_url,
        duration_sec=estimated_duration,
    )
