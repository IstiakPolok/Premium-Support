import json
import subprocess
from datetime import datetime
from pathlib import Path

from openpyxl import Workbook
from openpyxl.styles import Alignment, Font, PatternFill
from openpyxl.utils import get_column_letter


ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "outputs" / "psfm-30-day-seo-priority-2026-05-09"
DOC_PATH = ROOT / "docs" / "psfm-30-day-seo-publishing-priority.md"
XLSX_PATH = OUT_DIR / "PSFM 30-Day SEO Publishing Priority Queue.xlsx"


def load_priority_config():
    code = "$cfg=require 'config/psfm_seo_priority.php'; echo json_encode($cfg, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);"
    result = subprocess.run(["php", "-r", code], cwd=ROOT, check=True, capture_output=True, text=True)
    return json.loads(result.stdout)


def load_city_readiness():
    code = "$cfg=require 'config/psfm_seo.php'; echo json_encode($cfg['local_seo_city_readiness'] ?? [], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);"
    result = subprocess.run(["php", "-r", code], cwd=ROOT, check=True, capture_output=True, text=True)
    return json.loads(result.stdout)


def style_sheet(ws, widths=None):
    header_fill = PatternFill("solid", fgColor="10233F")
    header_font = Font(color="FFFFFF", bold=True)
    for cell in ws[1]:
        cell.fill = header_fill
        cell.font = header_font
        cell.alignment = Alignment(wrap_text=True, vertical="top")
    for row in ws.iter_rows(min_row=2):
        for cell in row:
            cell.alignment = Alignment(wrap_text=True, vertical="top")
    ws.freeze_panes = "A2"
    ws.sheet_view.showGridLines = False
    if widths:
        for idx, width in enumerate(widths, start=1):
            ws.column_dimensions[get_column_letter(idx)].width = width
    else:
        for idx, cell in enumerate(ws[1], start=1):
            ws.column_dimensions[get_column_letter(idx)].width = max(16, min(52, len(str(cell.value)) + 6))


def add_sheet(wb, title, headers, rows, widths=None):
    ws = wb.create_sheet(title)
    ws.append(headers)
    for row in rows:
        ws.append(row)
    style_sheet(ws, widths)
    return ws


def build_workbook(cfg, city_readiness):
    wb = Workbook()
    ws = wb.active
    ws.title = "Executive Summary"
    ws.append(["Area", "Locked Decision"])
    ws.append(["Publishing order", " -> ".join(cfg["publishing_order"])])
    ws.append(["premium-sa.com", cfg["domain_roles"]["premium-sa.com"]])
    ws.append(["psfm-sa.com", cfg["domain_roles"]["psfm-sa.com"]])
    ws.append(["Mass publishing", "Not allowed. Remaining combinations stay unpublished until unique content is reviewed."])
    ws.append(["Generated", datetime.now().strftime("%Y-%m-%d %H:%M Asia/Riyadh")])
    style_sheet(ws, [26, 110])

    add_sheet(
        wb,
        "Main Services",
        ["Priority", "Service", "Canonical URL", "Status / Control"],
        [[r["priority"], r["service"], r["canonical_url"], r["status"]] for r in cfg["main_service_pages"]],
        [10, 30, 42, 42],
    )
    add_sheet(
        wb,
        "Priority Cities",
        ["Priority", "City", "Canonical URL", "Readiness Fields"],
        [[
            r["priority"],
            r["city"],
            r["canonical_url"],
            "local_challenges, service_scope, procurement_checklist" if r["canonical_url"].replace("/locations/", "") in city_readiness else "pending",
        ] for r in cfg["priority_city_pages"]],
        [10, 22, 48, 46],
    )
    add_sheet(
        wb,
        "City Readiness",
        ["City Hub Slug", "Local Challenges", "Service Scope", "Procurement Checklist"],
        [[slug, "\n".join(data.get("local_challenges", [])), "\n".join(data.get("service_scope", [])), "\n".join(data.get("procurement_checklist", []))] for slug, data in city_readiness.items()],
        [48, 72, 72, 72],
    )
    add_sheet(
        wb,
        "First 24 City Services",
        ["Priority", "City", "Service", "Recommended URL", "Status / Manual Review Control"],
        [[r["priority"], r["city"], r["service"], r["recommended_url"], r["status"]] for r in cfg["service_city_first_30_days"]],
        [10, 18, 28, 52, 42],
    )
    add_sheet(
        wb,
        "Manual Review Holds",
        ["Hold Rule"],
        [[item] for item in cfg["service_city_hold_for_review"]],
        [110],
    )
    add_sheet(
        wb,
        "Top 30 Blog Cluster",
        ["Priority", "Topic", "Publishing Window", "Manual Review"],
        [[i, topic, "Days 24-27 for first 8-10 only", "Required before publish"] for i, topic in enumerate(cfg["blog_first_30"], start=1)],
        [10, 78, 34, 28],
    )
    add_sheet(
        wb,
        "30 Day Schedule",
        ["Days", "Action"],
        [[r["days"], r["action"]] for r in cfg["first_30_day_schedule"]],
        [14, 110],
    )
    add_sheet(
        wb,
        "Acceptance Criteria",
        ["Acceptance Criteria"],
        [[item] for item in cfg["acceptance_criteria"]],
        [110],
    )
    wb.save(XLSX_PATH)


def build_report(cfg, city_readiness):
    lines = [
        "# PSFM 30-Day SEO Publishing Priority",
        "",
        f"Prepared: {datetime.now().strftime('%Y-%m-%d %H:%M')} Asia/Riyadh",
        "",
        "## Summary",
        "",
        "- Publishing order is locked: " + " -> ".join(cfg["publishing_order"]) + ".",
        "- `premium-sa.com` remains the Saudi corporate SEO authority.",
        "- `psfm-sa.com` remains on-demand only and must not receive corporate FM/city/blog SEO content.",
        "- No mass publishing. Every new or expanded page must pass manual review before indexing.",
        "",
        "## 1. Main Service Pages",
        "",
        "| Priority | Service | Canonical URL | Status |",
        "|---:|---|---|---|",
    ]
    for row in cfg["main_service_pages"]:
        lines.append(f"| {row['priority']} | {row['service']} | `{row['canonical_url']}` | {row['status']} |")

    lines += [
        "",
        "## 2. Priority City Pages",
        "",
        "| Priority | City | Canonical URL | Readiness Fields |",
        "|---:|---|---|---|",
    ]
    for row in cfg["priority_city_pages"]:
        slug = row["canonical_url"].replace("/locations/", "")
        readiness = "Added" if slug in city_readiness else "Pending"
        lines.append(f"| {row['priority']} | {row['city']} | `{row['canonical_url']}` | {readiness} |")

    lines += [
        "",
        "### City Readiness Fields Added",
        "",
        "The first 8 city hubs now carry unique local challenges, service scope, and procurement checklist content. This supports buyer usefulness without publishing duplicate city-name-only pages.",
        "",
    ]
    for slug, data in city_readiness.items():
        lines.append(f"- `{slug}`: {len(data.get('local_challenges', []))} challenges, {len(data.get('service_scope', []))} scope points, {len(data.get('procurement_checklist', []))} procurement checks.")

    lines += [
        "",
        "## 3. First 24 Service + City Pages",
        "",
        "| Priority | City | Service | Recommended URL | Status |",
        "|---:|---|---|---|---|",
    ]
    for row in cfg["service_city_first_30_days"]:
        lines.append(f"| {row['priority']} | {row['city']} | {row['service']} | `{row['recommended_url']}` | {row['status']} |")

    lines += [
        "",
        "## 4. Top 30 Blog Cluster",
        "",
        "Publish only the first 8-10 in the first 30 days; keep the rest queued.",
        "",
    ]
    for idx, topic in enumerate(cfg["blog_first_30"], start=1):
        lines.append(f"{idx}. {topic}")

    lines += [
        "",
        "## 5. Backlinks / Google Business Updates",
        "",
        "- Start after the first service and city content updates are live.",
        "- Use Google Business Profile weekly service posts, Jeddah National Address consistency, LinkedIn updates, reputable Saudi citations, and real supplier/vendor profiles.",
        "- Reject paid spam links, PBNs, link farms, fake guest posts, automated link tools, and keyword-stuffed anchors.",
        "",
        "## Manual Review Holds",
        "",
    ]
    for item in cfg["service_city_hold_for_review"]:
        lines.append(f"- {item}")

    lines += [
        "",
        "## First 30-Day Schedule",
        "",
        "| Days | Action |",
        "|---|---|",
    ]
    for row in cfg["first_30_day_schedule"]:
        lines.append(f"| {row['days']} | {row['action']} |")

    lines += [
        "",
        "## Acceptance Criteria",
        "",
    ]
    for item in cfg["acceptance_criteria"]:
        lines.append(f"- {item}")

    DOC_PATH.write_text("\n".join(lines) + "\n", encoding="utf-8")


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    DOC_PATH.parent.mkdir(parents=True, exist_ok=True)
    cfg = load_priority_config()
    city_readiness = load_city_readiness()
    build_workbook(cfg, city_readiness)
    build_report(cfg, city_readiness)
    print(DOC_PATH)
    print(XLSX_PATH)


if __name__ == "__main__":
    main()
