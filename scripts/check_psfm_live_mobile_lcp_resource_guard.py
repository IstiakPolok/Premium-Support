import json
import re
from datetime import datetime, timezone
from html import unescape
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urljoin
from urllib.request import Request, urlopen

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-live-mobile-lcp-resource-guard-{EVIDENCE_DATE}.json"

BASE = "https://www.premium-sa.com"
DECORATIVE_HERO_PATH = "/media/about/20260503233041-premium-sa.com.jpg"
MOBILE_GUARD_MEDIA = "(min-width: 768px)"

PAGES = [
    "/service/manpower-supply-services",
    "/service/facilities-management",
    "/service",
    "/rfq",
    "/contact",
    "/blog",
    "/faqs",
    "/industries",
    "/locations",
    "/reviews",
]


def fetch(url, accept="text/html,application/xhtml+xml,*/*;q=0.8"):
    request = Request(
        url,
        headers={
            "User-Agent": f"PSFMMobileLcpResourceGuard/{EVIDENCE_DATE} (+https://www.premium-sa.com)",
            "Accept": accept,
        },
    )
    try:
        with urlopen(request, timeout=35) as response:
            raw = response.read()
            charset = response.headers.get_content_charset() or "utf-8"
            return {
                "status": response.status,
                "final_url": response.geturl(),
                "body": raw.decode(charset, errors="replace"),
                "error": None,
            }
    except HTTPError as exc:
        raw = exc.read()
        return {
            "status": exc.code,
            "final_url": exc.geturl(),
            "body": raw.decode("utf-8", errors="replace"),
            "error": str(exc),
        }
    except URLError as exc:
        return {
            "status": None,
            "final_url": url,
            "body": "",
            "error": str(exc),
        }


def attr_value(tag, name):
    pattern = rf"\b{name}\s*=\s*(['\"])(.*?)\1"
    match = re.search(pattern, tag, flags=re.I | re.S)
    return unescape(match.group(2).strip()) if match else ""


def css_links(body):
    links = []
    for tag in re.findall(r"<link\b[^>]*>", body, flags=re.I | re.S):
        rel = attr_value(tag, "rel").lower()
        href = attr_value(tag, "href")
        if "stylesheet" in rel and href:
            links.append(urljoin(BASE, href))
    return links


def image_preloads(body):
    rows = []
    for tag in re.findall(r"<link\b[^>]*>", body, flags=re.I | re.S):
        rel = attr_value(tag, "rel").lower()
        as_value = attr_value(tag, "as").lower()
        href = attr_value(tag, "href")
        if "preload" in rel and as_value == "image" and href:
            rows.append({
                "href": urljoin(BASE, href),
                "media": attr_value(tag, "media"),
                "fetchpriority": attr_value(tag, "fetchpriority"),
            })
    return rows


def inline_background_uses_old_hero(body):
    for tag in re.findall(r"<[^>]+\bstyle\s*=\s*(['\"]).*?\1[^>]*>", body, flags=re.I | re.S):
        style = attr_value(tag, "style")
        if DECORATIVE_HERO_PATH not in style:
            continue
        normalized = re.sub(r"\s+", " ", style.lower())
        if "background: url(" in normalized or "background-image: url(" in normalized:
            return True
    return False


def old_hero_preloads_without_media(preloads):
    return [
        preload for preload in preloads
        if DECORATIVE_HERO_PATH in preload["href"] and preload.get("media") != MOBILE_GUARD_MEDIA
    ]


def page_row(path):
    url = urljoin(BASE, path)
    response = fetch(url)
    body = response["body"]
    preloads = image_preloads(body)
    css = css_links(body)
    brand_css = [href for href in css if "psfm-brand-refresh" in href]
    issues = []

    if response["status"] != 200:
        issues.append(f"HTTP status is {response['status']}")
    if inline_background_uses_old_hero(body):
        issues.append("Old decorative hero is still exposed as an inline background URL.")
    bad_preloads = old_hero_preloads_without_media(preloads)
    if bad_preloads:
        issues.append("Old decorative hero preload is missing the tablet/desktop media guard.")
    if not brand_css:
        issues.append("PSFM brand CSS was not found in rendered links.")

    return {
        "path": path,
        "url": url,
        "status": response["status"],
        "final_url": response["final_url"],
        "has_old_hero_url": DECORATIVE_HERO_PATH in body,
        "inline_background_uses_old_hero": inline_background_uses_old_hero(body),
        "old_hero_preloads": [
            preload for preload in preloads
            if DECORATIVE_HERO_PATH in preload["href"]
        ],
        "old_hero_preloads_without_media_guard": bad_preloads,
        "brand_css": brand_css,
        "issues": issues,
    }


def css_guard_summary(hrefs):
    rows = []
    issues = []
    checked = set()
    for href in hrefs:
        if href in checked:
            continue
        checked.add(href)
        response = fetch(href, accept="text/css,*/*;q=0.8")
        body = response["body"]
        has_breadcrumb_guard = (
            '.site-breadcrumb-wrapper[style*="--psfm-breadcrumb-bg"]' in body
            and "background-image:none!important" in body.replace(" ", "")
        )
        rows.append({
            "href": href,
            "status": response["status"],
            "has_breadcrumb_mobile_guard": has_breadcrumb_guard,
        })
        if response["status"] != 200:
            issues.append(f"CSS {href} status is {response['status']}")
        if not has_breadcrumb_guard:
            issues.append(f"CSS {href} missing mobile breadcrumb background guard")
    return rows, issues


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    page_rows = [page_row(path) for path in PAGES]
    brand_hrefs = []
    for row in page_rows:
        brand_hrefs.extend(row["brand_css"])
    css_rows, css_issues = css_guard_summary(brand_hrefs)

    issues = []
    for row in page_rows:
        issues.extend(f"{row['path']}: {issue}" for issue in row["issues"])
    issues.extend(css_issues)

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass" if not issues else "needs_attention",
        "site": BASE,
        "purpose": "Verify mobile pages no longer expose decorative breadcrumb hero images as mobile-priority LCP resources.",
        "decorative_hero_path": DECORATIVE_HERO_PATH,
        "required_preload_media": MOBILE_GUARD_MEDIA,
        "pages_checked": len(page_rows),
        "css_checked": len(css_rows),
        "page_rows": page_rows,
        "css_rows": css_rows,
        "issues": issues,
        "limitation": "This is live HTML/CSS evidence. Browser network behavior was also checked during deployment, but Google field Core Web Vitals still requires Search Console or PageSpeed API field data.",
    }
    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "pages_checked": payload["pages_checked"],
        "css_checked": payload["css_checked"],
        "issues": issues,
    }, indent=2, ensure_ascii=False))
    if payload["status"] != "pass":
        raise SystemExit(1)


if __name__ == "__main__":
    main()
