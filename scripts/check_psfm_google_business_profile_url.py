import json
import re
from datetime import datetime, timezone
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urlparse
from urllib.request import Request, urlopen

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
CONFIG_PATH = ROOT / "config" / "psfm.php"
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-google-business-url-resolution-{EVIDENCE_DATE}.json"

GOOGLE_HOSTS = {
    "maps.app.goo.gl",
    "maps.google.com",
    "www.google.com",
    "google.com",
    "g.page",
}


def rel(path):
    return str(path.relative_to(ROOT)).replace("\\", "/")


def configured_urls():
    text = CONFIG_PATH.read_text(encoding="utf-8")
    urls = sorted(set(re.findall(r"https://(?:maps\.app\.goo\.gl|g\.page|www\.google\.com|maps\.google\.com)[^'\"\\s)]+", text)))
    return urls


def fetch_url(url):
    request = Request(
        url,
        headers={
            "User-Agent": f"PSFMGoogleBusinessUrlAudit/{EVIDENCE_DATE} (+https://www.premium-sa.com)",
            "Accept": "text/html,application/xhtml+xml,text/plain;q=0.9,*/*;q=0.8",
        },
        method="GET",
    )
    try:
        with urlopen(request, timeout=35) as response:
            response.read(2048)
            return {
                "requested_url": url,
                "status": response.status,
                "final_url": response.geturl(),
                "headers": {
                    "content_type": response.headers.get("Content-Type"),
                    "location": response.headers.get("Location"),
                },
                "error": None,
            }
    except HTTPError as exc:
        exc.read(2048)
        return {
            "requested_url": url,
            "status": exc.code,
            "final_url": exc.geturl(),
            "headers": {
                "content_type": exc.headers.get("Content-Type") if exc.headers else None,
                "location": exc.headers.get("Location") if exc.headers else None,
            },
            "error": str(exc),
        }
    except URLError as exc:
        return {
            "requested_url": url,
            "status": None,
            "final_url": url,
            "headers": {},
            "error": str(exc),
        }


def host_is_google(url):
    host = urlparse(url).netloc.lower()
    return host in GOOGLE_HOSTS or host.endswith(".google.com") or host.endswith(".googleusercontent.com")


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    urls = configured_urls()
    rows = []
    issues = []

    if not urls:
        issues.append("No Google Business profile or review URL found in config/psfm.php.")

    for url in urls:
        row = fetch_url(url)
        row["final_host"] = urlparse(row["final_url"]).netloc.lower()
        row["resolves_to_google"] = bool(row["status"] and 200 <= int(row["status"]) < 400 and host_is_google(row["final_url"]))
        rows.append(row)

        if not row["resolves_to_google"]:
            issues.append(f"Configured Google URL did not resolve to a Google host: {url}")

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass" if not issues else "needs_attention",
        "source_config": rel(CONFIG_PATH),
        "policy": "This audit only verifies URL resolution. It does not scrape, copy, or fabricate Google review content.",
        "urls_checked": len(rows),
        "rows": rows,
        "issues": issues,
    }
    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    print(json.dumps({
        "status": payload["status"],
        "output": rel(OUT_PATH),
        "urls_checked": len(rows),
        "issues": issues,
    }, indent=2, ensure_ascii=False))

    if issues:
        raise SystemExit(1)


if __name__ == "__main__":
    main()
