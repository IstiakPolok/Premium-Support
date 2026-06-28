import json
import re
from datetime import datetime, timezone
from html import unescape
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urljoin, urlparse
from urllib.request import Request, urlopen

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-live-rendered-seo-readability-{EVIDENCE_DATE}.json"

BASE = "https://www.premium-sa.com"
PAGES = [
    "/?lang=en",
    "/?lang=ar",
    "/service/facilities-management",
    "/service/facilities-management?lang=ar",
    "/rfq",
    "/rfq?lang=ar",
    "/contact",
    "/contact?lang=ar",
    "/industries",
    "/industries?lang=ar",
    "/blog",
    "/blog?lang=ar",
    "/faqs",
    "/faqs?lang=ar",
    "/reviews",
    "/reviews?lang=ar",
]

RECOMMENDED_META_DESCRIPTIONS = {
    "/?lang=en": "PSFM supports Saudi businesses with facility management, manpower supply, cleaning, HVAC, MEP, civil works, maintenance, and 24/7 support across key KSA cities.",
    "/contact?lang=ar": "تواصل مع PSFM في جدة لطلب خدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية في السعودية.",
}

BUYER_TERMS = [
    "facility",
    "management",
    "manpower",
    "cleaning",
    "maintenance",
    "hvac",
    "mep",
    "rfq",
    "quotation",
    "saudi",
    "jeddah",
    "إدارة",
    "مرافق",
    "قوى",
    "عاملة",
    "تنظيف",
    "صيانة",
    "السعودية",
]


def fetch(url, accept="text/html,application/xhtml+xml,text/plain;q=0.9,*/*;q=0.8"):
    request = Request(
        url,
        headers={
            "User-Agent": f"PSFMLiveRenderedSeoAudit/{EVIDENCE_DATE} (+https://www.premium-sa.com)",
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
                "headers": dict(response.headers.items()),
                "body": raw.decode(charset, errors="replace"),
                "error": None,
            }
    except HTTPError as exc:
        raw = exc.read()
        return {
            "status": exc.code,
            "final_url": exc.geturl(),
            "headers": dict(exc.headers.items()) if exc.headers else {},
            "body": raw.decode("utf-8", errors="replace"),
            "error": str(exc),
        }
    except URLError as exc:
        return {
            "status": None,
            "final_url": url,
            "headers": {},
            "body": "",
            "error": str(exc),
        }


def first_match(pattern, body, flags=re.I | re.S):
    match = re.search(pattern, body, flags)
    return unescape(match.group(1).strip()) if match else ""


def all_matches(pattern, body, flags=re.I | re.S):
    return [unescape(match.strip()) for match in re.findall(pattern, body, flags)]


def strip_tags(html):
    html = re.sub(r"<(script|style|noscript)[^>]*>.*?</\1>", " ", html, flags=re.I | re.S)
    text = re.sub(r"<[^>]+>", " ", html)
    return re.sub(r"\s+", " ", unescape(text)).strip()


def is_internal(url):
    parsed = urlparse(urljoin(BASE, url))
    return parsed.netloc in {"www.premium-sa.com", "premium-sa.com"}


def friendly_link_issues(body):
    issues = []
    for href in all_matches(r'<a\b[^>]*\bhref=["\']([^"\']+)["\']', body):
        absolute = urljoin(BASE, href)
        parsed = urlparse(absolute)
        if parsed.scheme not in {"http", "https"}:
            continue
        if not is_internal(absolute):
            continue
        path = parsed.path or "/"
        if path != "/" and path.endswith("/"):
            issues.append({"href": href, "issue": "internal URL has trailing slash"})
        if any(token in path.lower() for token in ["/index.php", ".php", "destory"]):
            issues.append({"href": href, "issue": "internal URL contains legacy or technical path"})
        if " " in href:
            issues.append({"href": href, "issue": "internal URL contains spaces"})
    return issues[:20]


def recommended_meta_fix(path, description):
    recommended = RECOMMENDED_META_DESCRIPTIONS.get(path)

    if not recommended or description == recommended:
        return None

    return {
        "field": "meta description",
        "current": description,
        "current_length": len(description),
        "recommended": recommended,
        "recommended_length": len(recommended),
        "guardrail": "Metadata wording only. Do not change URL, canonical, hreflang, redirect, sitemap, CRM, DNS, or campaign behavior.",
    }


def page_summary(path):
    url = urljoin(BASE, path)
    result = fetch(url)
    body = result["body"]
    text = strip_tags(body)
    title = first_match(r"<title[^>]*>(.*?)</title>", body)
    description = first_match(r'<meta\s+name=["\']description["\']\s+content=["\']([^"\']*)["\']', body)
    if not description:
        description = first_match(r'<meta\s+content=["\']([^"\']*)["\']\s+name=["\']description["\']', body)
    canonical = first_match(r'<link\s+rel=["\']canonical["\']\s+href=["\']([^"\']+)["\']', body)
    if not canonical:
        canonical = first_match(r'<link\s+href=["\']([^"\']+)["\']\s+rel=["\']canonical["\']', body)
    h1s = all_matches(r"<h1\b[^>]*>(.*?)</h1>", body)
    h1_text = [strip_tags(h1) for h1 in h1s]
    alternates = re.findall(
        r'<link\b[^>]*rel=["\']alternate["\'][^>]*hreflang=["\']([^"\']+)["\'][^>]*href=["\']([^"\']+)["\']',
        body,
        flags=re.I | re.S,
    )
    if not alternates:
        alternates = re.findall(
            r'<link\b[^>]*href=["\']([^"\']+)["\'][^>]*hreflang=["\']([^"\']+)["\'][^>]*rel=["\']alternate["\']',
            body,
            flags=re.I | re.S,
        )
        alternates = [(lang, href) for href, lang in alternates]

    page_issues = []
    if result["status"] != 200:
        page_issues.append(f"HTTP status is {result['status']}")
    if not title or not (25 <= len(title) <= 70):
        page_issues.append(f"title length outside target range: {len(title)}")
    if not description or not (90 <= len(description) <= 170):
        page_issues.append(f"description length outside target range: {len(description)}")
    if len(h1s) != 1:
        page_issues.append(f"expected one H1, found {len(h1s)}")
    if not canonical or not canonical.startswith(BASE):
        page_issues.append("canonical missing or not on premium-sa.com")
    if path.endswith("?lang=ar") and 'lang="ar"' not in body[:2000]:
        page_issues.append("Arabic page does not expose lang=ar near document head")
    if len(text) < 900:
        page_issues.append(f"rendered text too thin for LLM readability: {len(text)} chars")
    if not any(term.lower() in text.lower() for term in BUYER_TERMS):
        page_issues.append("rendered text lacks expected buyer/service vocabulary")

    link_issues = friendly_link_issues(body)
    if link_issues:
        page_issues.append(f"friendly link issues found: {len(link_issues)}")
    meta_fix = recommended_meta_fix(path, description)

    return {
        "url": url,
        "status": result["status"],
        "final_url": result["final_url"],
        "title": title,
        "title_length": len(title),
        "description": description,
        "description_length": len(description),
        "canonical": canonical,
        "h1_count": len(h1s),
        "h1": h1_text,
        "alternate_count": len(alternates),
        "has_en_alternate": any(lang.lower() in {"en", "en-sa"} for lang, _ in alternates),
        "has_ar_alternate": any(lang.lower() in {"ar", "ar-sa"} for lang, _ in alternates),
        "has_x_default": any(lang.lower() == "x-default" for lang, _ in alternates),
        "rendered_text_chars": len(text),
        "has_buyer_terms": any(term.lower() in text.lower() for term in BUYER_TERMS),
        "friendly_link_issues": link_issues,
        "recommended_meta_fix": meta_fix,
        "issues": page_issues,
        "error": result["error"],
    }


def llms_summary():
    llms = fetch(urljoin(BASE, "/llms.txt"), accept="text/plain,*/*;q=0.8")
    lims = fetch(urljoin(BASE, "/lims.txt"), accept="text/plain,*/*;q=0.8")
    body = llms["body"]
    issues = []
    if llms["status"] != 200:
        issues.append(f"llms.txt status is {llms['status']}")
    if "Premium Support Facility Management" not in body and "PSFM" not in body:
        issues.append("llms.txt missing PSFM identity")
    if "https://www.premium-sa.com" not in body:
        issues.append("llms.txt missing canonical domain")
    if len(strip_tags(body)) < 1200:
        issues.append("llms.txt content is too thin")
    if lims["status"] not in {200, 301, 302}:
        issues.append(f"lims.txt redirect/status unexpected: {lims['status']}")
    if not lims["final_url"].endswith("/llms.txt"):
        issues.append(f"lims.txt does not resolve to llms.txt: {lims['final_url']}")
    return {
        "llms_status": llms["status"],
        "llms_final_url": llms["final_url"],
        "llms_chars": len(body),
        "lims_status": lims["status"],
        "lims_final_url": lims["final_url"],
        "issues": issues,
    }


def reviews_summary(page_rows):
    rows = [row for row in page_rows if "/reviews" in row["url"]]
    issues = []
    for row in rows:
        result = fetch(row["url"])
        body = result["body"]
        if "maps.app.goo.gl/G8jaqfFYKQVdwFwv7" not in body:
            issues.append(f"{row['url']} missing configured Google Business profile URL")
        if "google_business_profile_click" not in body:
            issues.append(f"{row['url']} missing Google profile click tracking")
        if "google_review_request_click" not in body:
            issues.append(f"{row['url']} missing Google review request click tracking")
        if "invented ratings" not in body and "تقييمات مخترعة" not in body:
            issues.append(f"{row['url']} missing real-review authenticity note")
    return {
        "checked_pages": len(rows),
        "profile_url": "https://maps.app.goo.gl/G8jaqfFYKQVdwFwv7",
        "issues": issues,
    }


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    page_rows = [page_summary(path) for path in PAGES]
    llms = llms_summary()
    reviews = reviews_summary(page_rows)
    issues = []
    for row in page_rows:
        issues.extend(f"{row['url']}: {issue}" for issue in row["issues"])
    issues.extend(f"llms.txt: {issue}" for issue in llms["issues"])
    issues.extend(f"reviews: {issue}" for issue in reviews["issues"])

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass" if not issues else "needs_attention",
        "pages_checked": len(page_rows),
        "pages": page_rows,
        "llms": llms,
        "google_reviews": reviews,
        "issues": issues,
    }
    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "pages_checked": len(page_rows),
        "issue_count": len(issues),
        "issues": issues[:20],
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
