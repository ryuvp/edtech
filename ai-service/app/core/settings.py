import os


class LLMSettings:
    def __init__(self) -> None:
        self.provider = os.getenv("LLM_PROVIDER", "mock")
        self.model = os.getenv("LLM_MODEL", "unset")
        self.temperature = float(os.getenv("LLM_TEMPERATURE", "0.2"))
        self.max_tokens = int(os.getenv("LLM_MAX_TOKENS", "1200"))
        self.timeout_sec = int(os.getenv("LLM_TIMEOUT_SEC", "30"))
        self.api_key = os.getenv("LLM_API_KEY", "")
        self.api_base = os.getenv("LLM_API_BASE", "")
        self.api_version = os.getenv("LLM_API_VERSION", "")
