#!/usr/bin/env python
"""Small PSFM OpenAI CLI wrapper backed by the official OpenAI Python SDK."""

from __future__ import annotations

import argparse
import json
import os
import sys
from pathlib import Path

from openai import OpenAI


DEFAULT_MODEL = "gpt-5.5"
DEFAULT_ENDPOINT = "https://api.openai.com/v1/responses"


def load_env_file(path: Path) -> None:
    if not path.exists():
        return

    for raw_line in path.read_text(encoding="utf-8", errors="ignore").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue

        key, value = line.split("=", 1)
        key = key.strip()
        value = value.strip().strip('"').strip("'")
        if key and key not in os.environ:
            os.environ[key] = value


def configured(value: str | None) -> bool:
    return bool(value and value.strip())


def client() -> OpenAI:
    api_key = os.environ.get("OPENAI_API_KEY")
    if not configured(api_key):
        raise RuntimeError("OPENAI_API_KEY is not configured.")
    return OpenAI(api_key=api_key, timeout=30.0, max_retries=0)


def cmd_status(args: argparse.Namespace) -> int:
    try:
        import openai

        sdk_version = getattr(openai, "__version__", "unknown")
    except Exception:
        sdk_version = "unknown"

    result = {
        "openai_sdk": sdk_version,
        "openai_api_key": "configured" if configured(os.environ.get("OPENAI_API_KEY")) else "missing",
        "responses_endpoint": os.environ.get("OPENAI_RESPONSES_ENDPOINT", DEFAULT_ENDPOINT),
        "psfm_ai_model": os.environ.get("PSFM_AI_MODEL", DEFAULT_MODEL),
    }

    if args.live:
        try:
            page = client().models.list()
            result["live_api"] = "ok"
            result["models_seen"] = len(getattr(page, "data", []) or [])
        except Exception as exc:
            result["live_api"] = "failed"
            result["error"] = str(exc)

    print(json.dumps(result, indent=2))
    return 0 if result.get("live_api") != "failed" else 1


def cmd_models_list(args: argparse.Namespace) -> int:
    page = client().models.list()
    models = sorted([item.id for item in getattr(page, "data", []) or []])
    for model in models[: args.limit]:
        print(model)
    if len(models) > args.limit:
        print(f"... {len(models) - args.limit} more")
    return 0


def cmd_responses_smoke(args: argparse.Namespace) -> int:
    response = client().responses.create(
        model=args.model,
        input=args.input,
        max_output_tokens=args.max_output_tokens,
        store=False,
    )
    output_text = getattr(response, "output_text", "") or ""
    result = {
        "status": "ok",
        "model": args.model,
        "response_id": getattr(response, "id", None),
        "output_preview": output_text.strip()[:300],
    }
    print(json.dumps(result, indent=2))
    return 0


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(prog="openai", description="PSFM OpenAI CLI wrapper")
    parser.add_argument("--env-file", default=".env", help="Env file to load before running.")

    subparsers = parser.add_subparsers(dest="command", required=True)

    status = subparsers.add_parser("status", help="Show redacted local OpenAI readiness.")
    status.add_argument("--live", action="store_true", help="Call the OpenAI API models endpoint.")
    status.set_defaults(func=cmd_status)

    models = subparsers.add_parser("models", help="Model commands.")
    models_sub = models.add_subparsers(dest="models_command", required=True)
    models_list = models_sub.add_parser("list", help="List accessible model ids.")
    models_list.add_argument("--limit", type=int, default=20)
    models_list.set_defaults(func=cmd_models_list)

    responses = subparsers.add_parser("responses", help="Responses API commands.")
    responses_sub = responses.add_subparsers(dest="responses_command", required=True)
    smoke = responses_sub.add_parser("smoke", help="Run a minimal Responses API smoke request.")
    smoke.add_argument("--model", default=os.environ.get("PSFM_AI_MODEL", DEFAULT_MODEL))
    smoke.add_argument("--input", default='Return only: {"status":"ok"}')
    smoke.add_argument("--max-output-tokens", type=int, default=60)
    smoke.set_defaults(func=cmd_responses_smoke)

    return parser


def main(argv: list[str] | None = None) -> int:
    parser = build_parser()
    args = parser.parse_args(argv)
    load_env_file(Path(args.env_file))

    try:
        return int(args.func(args))
    except Exception as exc:
        print(f"OpenAI CLI error: {exc}", file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
