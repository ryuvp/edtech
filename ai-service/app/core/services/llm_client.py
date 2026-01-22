import json
import time
from dataclasses import dataclass
from typing import Protocol

from openai import APIConnectionError, APIError, APITimeoutError, OpenAI, RateLimitError

from app.core.settings import LLMSettings


class LLMClient(Protocol):
    def generate(self, prompt: str) -> str:
        raise NotImplementedError


@dataclass
class MockLLMClient:
    def generate(self, prompt: str) -> str:
        raise NotImplementedError("MockLLMClient must be constructed with a generator")


@dataclass
class StaticMockLLMClient:
    generator: callable

    def generate(self, prompt: str) -> str:
        return json.dumps(self.generator())


@dataclass
class RealLLMClient:
    settings: LLMSettings
    last_usage: dict | None = None

    def generate(self, prompt: str) -> str:
        # For Azure OpenAI, swap to AzureOpenAI and use azure_endpoint + api_version.
        # Example:
        # client = AzureOpenAI(
        #     api_key=self.settings.api_key,
        #     azure_endpoint=self.settings.api_base,
        #     api_version=self.settings.api_version,
        #     timeout=self.settings.timeout_sec,
        # )
        client = OpenAI(api_key=self.settings.api_key, timeout=self.settings.timeout_sec)
        if self.settings.api_base:
            client = OpenAI(
                api_key=self.settings.api_key,
                base_url=self.settings.api_base,
                timeout=self.settings.timeout_sec,
            )

        attempts = 0
        while True:
            try:
                start = time.perf_counter()
                response = client.chat.completions.create(
                    model=self.settings.model,
                    messages=[
                        {
                            "role": "system",
                            "content": "You are a precise JSON generator for language exams.",
                        },
                        {"role": "user", "content": prompt},
                    ],
                    temperature=self.settings.temperature,
                    max_tokens=self.settings.max_tokens,
                    response_format={"type": "json_object"},
                )
                self.last_usage = response.usage.model_dump() if response.usage else None
                content = response.choices[0].message.content or ""
                if not content.strip():
                    raise RuntimeError("LLM returned empty response")
                return content
            except (RateLimitError, APIConnectionError, APITimeoutError, APIError):
                attempts += 1
                if attempts > 2:
                    raise
            finally:
                _ = start if "start" in locals() else None
