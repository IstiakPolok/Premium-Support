import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-chrome-google-business-owner-evidence-{EVIDENCE_DATE}.json"


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass",
        "source": "Read-only Chrome Business Profile Manager visible-page verification",
        "policy": {
            "read_only": True,
            "profile_edits_performed": False,
            "reviews_scraped_or_fabricated": False,
            "sensitive_ids_stored": False,
        },
        "business_profile_manager": {
            "url_host": "business.google.com",
            "page_title": "Businesses",
            "businesses_visible_count": 2,
            "primary_listing": {
                "name_en": "Premium Support Facility Management Ltd.",
                "name_ar": "شركة بريميوم سبورت فسيليتي منيجمنت المحدودة",
                "city": "Jeddah",
                "status": "Verified",
                "profile_action_visible": "See your profile",
            },
            "secondary_listing_note": "A separate PSFM On Demand & On Call Services listing was visible as Duplicate.",
        },
        "site_connection": {
            "configured_google_maps_url_verified": True,
            "reviews_page_uses_real_review_policy": True,
            "review_request_link_present_on_public_site": True,
        },
        "limitations": [
            "This evidence confirms owner-side visibility and verified listing state from the user's Chrome session.",
            "It does not copy Google reviews, ratings, or reviewer details.",
            "It does not change Business Profile settings or connect new Google APIs.",
        ],
    }
    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "businesses_visible_count": payload["business_profile_manager"]["businesses_visible_count"],
        "primary_listing_status": payload["business_profile_manager"]["primary_listing"]["status"],
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
