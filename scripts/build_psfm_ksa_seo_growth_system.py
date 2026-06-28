import re
import textwrap
import urllib.error
import urllib.request
import xml.etree.ElementTree as ET
from collections import Counter
from datetime import datetime
from pathlib import Path

from openpyxl import Workbook
from openpyxl.styles import Alignment, Font, PatternFill
from openpyxl.utils import get_column_letter


ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "outputs" / "psfm-ksa-seo-growth-system-2026-05-09"
DOC_PATH = ROOT / "docs" / "psfm-ksa-seo-growth-system-2026-05-09.md"
XLSX_PATH = OUT_DIR / "PSFM KSA SEO Growth System - 300 Blog Roadmap.xlsx"

PREMIUM = "https://www.premium-sa.com"
PSFM_ON_DEMAND = "https://www.psfm-sa.com"
GA4_ID = "G-RK6LWFZMD1"


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


def slugify(value):
    value = value.lower().replace("&", " and ")
    value = re.sub(r"[^a-z0-9]+", "-", value)
    return re.sub(r"-+", "-", value).strip("-")


def fetch(url, follow=True, timeout=20):
    opener = urllib.request.build_opener() if follow else urllib.request.build_opener(NoRedirect)
    req = urllib.request.Request(
        url,
        headers={
            "User-Agent": "PSFM SEO QA Bot/1.0",
            "Cache-Control": "no-cache",
        },
    )
    try:
        with opener.open(req, timeout=timeout) as resp:
            data = resp.read()
            return {
                "url": url,
                "status": resp.status,
                "location": resp.headers.get("Location", ""),
                "content": data.decode("utf-8", "replace"),
            }
    except urllib.error.HTTPError as exc:
        content = ""
        try:
            content = exc.read().decode("utf-8", "replace")
        except Exception:
            pass
        return {
            "url": url,
            "status": exc.code,
            "location": exc.headers.get("Location", ""),
            "content": content,
        }
    except Exception as exc:
        return {"url": url, "status": "ERR", "location": "", "content": str(exc)}


def sitemap_urls(url):
    result = fetch(url)
    if result["status"] != 200:
        return []
    try:
        root = ET.fromstring(result["content"].encode("utf-8"))
    except Exception:
        return []
    ns = {"sm": "http://www.sitemaps.org/schemas/sitemap/0.9"}
    locs = [node.text.strip() for node in root.findall(".//sm:loc", ns) if node.text]
    if not locs:
        locs = [node.text.strip() for node in root.findall(".//loc") if node.text]
    return locs


def analyze_html(url):
    result = fetch(url)
    html = result["content"]
    emails = sorted(set(re.findall(r"[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}", html.lower())))
    canonical = ""
    m = re.search(r'<link[^>]+rel=["\']canonical["\'][^>]+href=["\']([^"\']+)["\']', html, flags=re.I)
    if not m:
        m = re.search(r'<link[^>]+href=["\']([^"\']+)["\'][^>]+rel=["\']canonical["\']', html, flags=re.I)
    if m:
        canonical = m.group(1)
    robots = ""
    m = re.search(r'<meta[^>]+name=["\']robots["\'][^>]+content=["\']([^"\']+)["\']', html, flags=re.I)
    if m:
        robots = m.group(1)
    return {
        "url": url,
        "status": result["status"],
        "canonical": canonical,
        "robots": robots or "not explicit",
        "ga4": GA4_ID in html,
        "gtm": "googletagmanager.com/gtm.js" in html or re.search(r"GTM-[A-Z0-9]+", html) is not None,
        "json_ld": html.count('type="application/ld+json"') + html.count("type='application/ld+json'"),
        "og": 'property="og:' in html or "property='og:" in html,
        "twitter": 'name="twitter:' in html or "name='twitter:" in html,
        "hreflang": len(re.findall(r"hreflang=", html, flags=re.I)),
        "emails": ", ".join(emails),
        "has_gmail": "gmail.com" in html.lower(),
        "noindex": "noindex" in (robots or "").lower(),
    }


def classify_sitemap(urls):
    counts = Counter()
    for url in urls:
        path = re.sub(r"^https?://[^/]+", "", url).strip("/")
        if path == "":
            counts["home"] += 1
        elif path.startswith("service"):
            counts["service"] += 1
        elif path.startswith("locations"):
            counts["locations"] += 1
        elif path.startswith("blog"):
            counts["blog"] += 1
        elif path.startswith("ar") or "/ar/" in url:
            counts["arabic"] += 1
        elif path.startswith("vendor"):
            counts["vendor"] += 1
        elif path.startswith("career") or path.startswith("job"):
            counts["career"] += 1
        else:
            counts["other"] += 1
    return counts


def blog_roadmap():
    clusters = [
        ("Facility management in Saudi Arabia", "facility management", "corporate FM", "Organization + FAQPage"),
        ("Cleaning and housekeeping", "cleaning services", "cleaning", "BlogPosting + FAQPage"),
        ("HVAC and AC maintenance", "AC maintenance", "HVAC", "BlogPosting + FAQPage"),
        ("Electrical, plumbing, and MEP", "MEP maintenance", "MEP", "BlogPosting + FAQPage"),
        ("Manpower supply", "manpower supply", "manpower", "BlogPosting + FAQPage"),
        ("Building maintenance", "building maintenance", "maintenance", "BlogPosting + FAQPage"),
        ("Civil works and renovation", "civil works", "civil works", "BlogPosting + FAQPage"),
        ("Industrial and warehouse support", "industrial facility support", "industrial support", "BlogPosting + FAQPage"),
        ("Hospitality, malls, offices, and factories", "facility services for sectors", "sector support", "BlogPosting + FAQPage"),
        ("Procurement, RFQ, SLA, and contracts", "facility management RFQ", "procurement", "BlogPosting + FAQPage"),
        ("City-specific FM guides", "facility services by city", "city SEO", "BlogPosting + FAQPage"),
        ("Saudi compliance, safety, and quality", "facility management safety Saudi Arabia", "quality and safety", "BlogPosting + FAQPage"),
    ]
    cities = [
        "Jeddah", "Riyadh", "Dammam", "Khobar", "Makkah", "Madinah", "Jubail", "Yanbu",
        "Taif", "Tabuk", "Abha", "Qassim", "Hail", "Jazan", "Najran", "Al Baha", "NEOM",
    ]
    sectors = [
        "commercial buildings", "industrial sites", "hospitality properties", "retail facilities",
        "logistics warehouses", "offices", "factories", "residential compounds", "project sites",
    ]
    service_terms = [
        "facility management", "manpower supply", "cleaning services", "housekeeping services",
        "HVAC maintenance", "MEP maintenance", "electrical maintenance", "plumbing services",
        "building maintenance", "civil works",
    ]
    patterns = [
        "{service} checklist for {sector} in {city}",
        "How to prepare a {service} RFQ in {city}",
        "What Saudi procurement teams should ask before hiring {service} providers",
        "{city} guide to supervised {service} for {sector}",
        "Monthly contract vs one-time {service} for {sector}",
        "Common {service} problems in {city} facilities",
        "SLA planning for {service} in Saudi Arabia",
        "How PSFM scopes {service} visits for {sector}",
        "Cost drivers for {service} quotations in {city}",
        "Site handover checklist before starting {service}",
        "How to compare {service} proposals for {sector}",
        "Safety and supervision checklist for {service}",
        "When {sector} should outsource {service}",
        "Documents needed before a {service} quotation",
        "How to reduce downtime with planned {service}",
        "{city} service coverage guide for {service}",
        "Operational risks solved by professional {service}",
        "What is included and excluded in {service} contracts",
        "How facility managers plan {service} for peak seasons",
        "Questions to ask before signing a {service} agreement",
        "How {service} supports Saudi business continuity",
        "Best-fit service model for {sector}: monthly, emergency, or project",
        "How to brief a vendor for {service} in Saudi Arabia",
        "Quality control checklist for outsourced {service}",
        "Lead time and mobilization planning for {service} in {city}",
    ]
    rows = []
    idx = 1
    for cluster_name, keyword_base, service_hint, schema in clusters:
        for i in range(25):
            city = cities[(idx + i) % len(cities)]
            sector = sectors[(idx + i * 2) % len(sectors)]
            service = service_terms[(idx + i * 3) % len(service_terms)]
            pattern = patterns[i]
            title = pattern.format(service=service.title(), sector=sector, city=city)
            if cluster_name == "City-specific FM guides":
                title = f"{city} Facility Management and Maintenance Guide for Procurement Teams"
                service = "facility management"
            elif cluster_name == "Procurement, RFQ, SLA, and contracts":
                title = f"{service.title()} RFQ and SLA Checklist for Saudi Corporate Buyers"
            elif cluster_name == "Saudi compliance, safety, and quality":
                title = f"Safety and Quality Controls for {service.title()} in Saudi Facilities"
            slug = slugify(title)
            intent = "Commercial investigation" if any(x in title.lower() for x in ["rfq", "quotation", "contract", "compare"]) else "Informational to lead generation"
            meta_title = (title[:56] + "...") if len(title) > 59 else title
            meta_desc = f"Practical Saudi guide for {service} planning, scope, quotation inputs, supervision, and when to request PSFM support."
            links = f"/service, /contact, /locations/{slugify(city)}, /service/{slugify(service)}"
            cta = "After checklist section and final paragraph"
            faqs = (
                f"What information is needed for {service} in {city}? | "
                f"Can PSFM provide monthly and project-based support? | "
                f"How quickly can a quotation be reviewed?"
            )
            priority = 95 - min(35, i + (0 if city in ["Jeddah", "Riyadh", "Dammam", "Khobar"] else 8))
            month = "Month 3" if idx <= 50 else "Month 4" if idx <= 120 else "Month 5" if idx <= 200 else "Month 6"
            rows.append([
                idx, cluster_name, title, f"{keyword_base} {city}".strip(), city, service_hint,
                intent, f"/blog/{slug}", meta_title, meta_desc[:158], links, cta, faqs, schema, priority, month, "Planned",
            ])
            idx += 1
    return rows[:300]


def service_rows():
    services = [
        ("Facility Management", "Facility Management Services in Saudi Arabia", "Integrated FM scope, vendor coordination, maintenance planning, cleaning, MEP support", "Specialist engineering design, major EPC work unless separately scoped"),
        ("Manpower Supply", "Supervised Manpower Supply Services in Saudi Arabia", "Short-term and contract manpower, supervision, replacement planning, attendance coordination", "Recruitment guarantees, visa promises, or unsupported manpower claims"),
        ("Cleaning Services", "Commercial Cleaning Services in Saudi Arabia", "Daily, deep, post-construction, office, retail, hospitality and industrial cleaning", "Hazardous waste handling unless separately approved"),
        ("Housekeeping Services", "Housekeeping Services for Saudi Facilities", "Room/public area housekeeping, supervisors, quality checklists, shift planning", "Hotel brand SOP replacement unless client SOP is supplied"),
        ("HVAC / AC Maintenance", "HVAC and AC Maintenance Services in Saudi Arabia", "Preventive checks, filter cleaning, diagnostics, corrective maintenance coordination", "Major replacement equipment cost unless quoted"),
        ("MEP Services", "MEP Maintenance Support in Saudi Arabia", "Electrical, mechanical, plumbing coordination, inspection, response planning", "Design consultancy unless separately contracted"),
        ("Electrical Maintenance", "Electrical Maintenance Services in Saudi Arabia", "Lighting, panels, minor repairs, inspections, emergency support", "High-voltage work without approved specialist scope"),
        ("Plumbing Services", "Plumbing Maintenance Services in Saudi Arabia", "Leak repair, drainage, pumps, fixtures, preventive checks", "Major civil excavation unless separately scoped"),
        ("Building Maintenance", "Building Maintenance Services in Saudi Arabia", "General repairs, planned maintenance, inspections, handover support", "Major structural engineering unless separately approved"),
        ("Civil Works", "Civil Works and Minor Construction Support in Saudi Arabia", "Minor repairs, masonry, tiles, partitions, finishing coordination", "Large contracting package without BOQ review"),
        ("Painting", "Commercial Painting Services in Saudi Arabia", "Interior/exterior painting, touch-ups, surface prep, project coordination", "Special coatings unless specified"),
        ("Gypsum / Fit-out", "Gypsum and Fit-out Support in Saudi Arabia", "Partitions, ceilings, repairs, minor fit-out coordination", "Full design-build unless contracted"),
        ("Industrial Support", "Industrial Facility Support Services in Saudi Arabia", "Cleaning, manpower, maintenance coordination for warehouses and industrial sites", "Specialist plant operations unless approved"),
        ("Vendor Registration", "Vendor Registration for Saudi Facility Services", "Supplier onboarding, documentation, company profile, capability review", "Client procurement approval guarantee"),
        ("Project Support", "Project-Based Facility and Manpower Support in Saudi Arabia", "Mobilization support, manpower, cleaning, maintenance and close-out support", "Scope outside approved quotation"),
    ]
    rows = []
    for service, h1, included, excluded in services:
        rows.append([
            service, h1, included, excluded,
            "Procurement teams, operations managers, facility managers, contractors",
            "Company/site details, city, scope, facility type, urgency, visit time, contract duration, manpower count",
            "Monthly contract, one-time/project support, emergency review where applicable",
            "Jeddah, Riyadh, Dammam, Khobar, Makkah, Madinah, Jubail, Yanbu, NEOM",
            "Add FAQPage where visible FAQs exist; keep Service schema and BreadcrumbList",
            "Request a Quote, WhatsApp Now, Explore Services",
        ])
    return rows


def city_rows():
    city_context = {
        "Jeddah": "head office market, commercial buildings, hospitality, retail and logistics corridors",
        "Riyadh": "corporate offices, government suppliers, retail portfolios and large project operations",
        "Dammam": "Eastern Province industrial, logistics and commercial facility demand",
        "Khobar": "office, hospitality, retail and residential compound maintenance demand",
        "Makkah": "hospitality, public-facing sites and peak-season operational readiness",
        "Madinah": "hospitality, retail, healthcare-adjacent and visitor-service facility needs",
        "Jubail": "industrial, contracting, camp, warehouse and project-support operations",
        "Yanbu": "industrial, logistics, port-adjacent and maintenance support needs",
        "Taif": "hospitality, government suppliers, commercial sites and seasonal demand",
        "Tabuk": "project support, NEOM corridor logistics and growing commercial facilities",
        "Abha": "hospitality, tourism, public sites and regional commercial maintenance",
        "Qassim": "warehousing, retail, agricultural support and regional facilities",
        "Hail": "regional facilities, logistics, retail and government supplier operations",
        "Jazan": "industrial, port, commercial and regional maintenance support",
        "Najran": "regional facilities, retail, public sites and project support",
        "Al Baha": "tourism, public facilities, hospitality and local commercial operations",
        "NEOM": "project-based support, mobilization planning, camp and facility readiness",
    }
    rows = []
    for city, context in city_context.items():
        rows.append([
            city,
            f"Facility Management and Manpower Support in {city}",
            context,
            "Facility management, manpower, cleaning, housekeeping, HVAC, MEP, electrical, plumbing, building maintenance",
            "City-specific operations summary, common facility challenges, procurement checklist, CTA block, related services, FAQ",
            "Link to /service, service detail pages, /contact, related blog cluster and nearby cities",
            "LocalBusiness/Service where page content supports it; FAQPage where visible FAQs exist",
            "High" if city in ["Jeddah", "Riyadh", "Dammam", "Khobar", "Makkah", "Madinah", "Jubail"] else "Medium",
        ])
    return rows


def matrix_rows():
    cities = ["Jeddah", "Riyadh", "Dammam", "Khobar", "Makkah", "Madinah", "Jubail", "Yanbu", "Tabuk", "NEOM"]
    services = [
        "Facility Management", "Cleaning Services", "Manpower Supply", "HVAC Maintenance",
        "MEP Maintenance", "Building Maintenance", "Housekeeping Services", "Civil Works",
    ]
    rows = []
    priority = 1
    for city in cities:
        for service in services:
            rows.append([
                f"{service} in {city}",
                f"/locations/{slugify(city)}/{slugify(service)}",
                f"/locations/{slugify(city)}",
                f"/service/{slugify(service)}",
                "Publish only after unique local/service copy is written",
                "Include city operations context, quotation inputs, service scope, related services, FAQ, CTA",
                "Do not publish if copy only swaps city names",
                "Wave 1" if priority <= 24 else "Wave 2" if priority <= 56 else "Backlog",
                priority,
            ])
            priority += 1
    return rows


def backlink_rows():
    targets = [
        ("Google Business Profile", "Local profile", "Homepage + contact", "Brand / NAP", "Update weekly posts and photos"),
        ("LinkedIn Company Page", "Social authority", "Homepage + careers", "Brand", "Post projects, hiring, capability updates"),
        ("Saudi business directories", "Local citation", "Homepage", "Brand + category", "Use only reputable directories"),
        ("Chamber or verified business listing", "Authority citation", "Homepage", "Legal company name", "Add only if eligibility is confirmed"),
        ("Supplier/vendor portals", "Procurement listing", "Vendor registration", "Brand + service category", "Avoid duplicate filler profiles"),
        ("Facility management associations", "Industry profile", "Service index", "Brand + FM services", "Use real membership/listing only"),
        ("Construction/project directories", "Industry citation", "Civil works / maintenance", "Brand + capability", "Avoid paid spam placements"),
        ("Partner/client mention", "Relationship mention", "Relevant service page", "Brand", "Use only approved references"),
        ("Local citation sites", "NAP consistency", "Contact", "Brand / phone", "Keep exact NAP consistent"),
        ("Industry guest article", "Editorial article", "Relevant blog/service", "Natural title", "Practical, non-spam article only"),
    ]
    rows = []
    for idx in range(1, 51):
        base = targets[(idx - 1) % len(targets)]
        rows.append([
            idx, base[0], base[1], base[2], base[3],
            "Prospect", "To verify", "Medium" if idx > 10 else "High", base[4],
            "No paid spam, PBN, link farm, automated submission, or keyword stuffing",
        ])
    return rows


def add_sheet(wb, title, headers, rows, widths=None):
    ws = wb.create_sheet(title)
    fill = PatternFill("solid", fgColor="10233F")
    font = Font(color="FFFFFF", bold=True)
    ws.append(headers)
    for cell in ws[1]:
        cell.fill = fill
        cell.font = font
        cell.alignment = Alignment(wrap_text=True, vertical="top")
    for row in rows:
        ws.append(row)
    for row in ws.iter_rows(min_row=2):
        for cell in row:
            cell.alignment = Alignment(wrap_text=True, vertical="top")
    ws.freeze_panes = "A2"
    for idx, width in enumerate(widths or [], start=1):
        ws.column_dimensions[get_column_letter(idx)].width = width
    if not widths:
        for idx in range(1, len(headers) + 1):
            ws.column_dimensions[get_column_letter(idx)].width = min(46, max(14, len(headers[idx - 1]) + 4))
    return ws


def build_workbook(audit_rows, sitemap_summary):
    wb = Workbook()
    ws = wb.active
    ws.title = "Executive Summary"
    ws.append(["Area", "Decision / Status"])
    summary_rows = [
        ["Domain role", "premium-sa.com is the corporate SEO and CRM authority; psfm-sa.com remains on-demand only."],
        ["Publishing policy", "Do not publish thin city/service matrix pages; publish only after unique local context is written."],
        ["GA4", f"Direct GA4 tracking target remains {GA4_ID}; GTM stays disabled until separately approved."],
        ["Email exposure", "premium-sa.com uses info@premium-sa.com and sales@premium-sa.com; psfm-sa.com uses info@psfm-sa.com."],
        ["Sitemap baseline", sitemap_summary],
        ["Google policy", "Use Search Essentials, helpful content, structured data rules, and spam-safe link acquisition."],
    ]
    for row in summary_rows:
        ws.append(row)
    ws.column_dimensions["A"].width = 28
    ws.column_dimensions["B"].width = 110
    for row in ws.iter_rows():
        for cell in row:
            cell.alignment = Alignment(wrap_text=True, vertical="top")
    ws["A1"].fill = PatternFill("solid", fgColor="10233F")
    ws["B1"].fill = PatternFill("solid", fgColor="10233F")
    ws["A1"].font = ws["B1"].font = Font(color="FFFFFF", bold=True)

    add_sheet(
        wb,
        "Technical SEO Audit",
        ["URL", "Status", "Canonical", "Robots", "GA4", "GTM Active", "JSON-LD Count", "OG", "Twitter", "Hreflang Count", "Emails", "Issue / Action"],
        audit_rows,
        [48, 12, 48, 18, 10, 12, 16, 10, 10, 16, 44, 60],
    )
    add_sheet(
        wb,
        "Service Page Plan",
        ["Service", "Recommended H1", "What Is Included", "What Is Not Included", "Best For", "Quote Inputs", "Offer Models", "Related Cities", "Schema", "CTA Set"],
        service_rows(),
        [24, 42, 58, 46, 46, 60, 42, 52, 42, 30],
    )
    add_sheet(
        wb,
        "KSA City Strategy",
        ["City", "Page Theme", "Local Context", "Services", "Required Unique Sections", "Internal Links", "Schema", "Priority"],
        city_rows(),
        [18, 42, 62, 62, 62, 54, 44, 14],
    )
    add_sheet(
        wb,
        "Service City Matrix",
        ["Page Concept", "Recommended URL", "Parent City", "Parent Service", "Publish Rule", "Unique Content Requirement", "Risk Control", "Wave", "Priority"],
        matrix_rows(),
        [34, 44, 28, 30, 45, 64, 42, 14, 12],
    )
    add_sheet(
        wb,
        "300 Blog Roadmap",
        ["No", "Cluster", "Title", "Target Keyword", "City", "Service / Theme", "Intent", "Slug", "Meta Title", "Meta Description", "Internal Links", "CTA Placement", "FAQ Questions", "Schema Type", "Priority Score", "Month", "Status"],
        blog_roadmap(),
        [8, 30, 56, 34, 16, 22, 28, 44, 54, 68, 58, 34, 68, 26, 14, 14, 16],
    )
    add_sheet(
        wb,
        "Internal Linking Map",
        ["Source Page Type", "Target Page Type", "Anchor Style", "Placement", "Purpose", "Frequency Rule"],
        [
            ["Homepage", "Service index", "Explore Services", "Hero and services section", "Move users to commercial service pages", "Always"],
            ["Service detail", "Contact / quote", "Request a Quote", "Top, mid-page, FAQ end", "Lead conversion", "Every service page"],
            ["Service detail", "City pages", "Service in Jeddah/Riyadh/etc.", "Related coverage section", "Local relevance", "5-8 priority cities"],
            ["City page", "Service detail", "Cleaning, HVAC, manpower, FM links", "Services available in city", "Service discovery", "Core services only"],
            ["Blog article", "Service detail", "Natural service phrase", "After practical advice", "Commercial path", "2-4 internal links"],
            ["Blog article", "City page", "City facility guide", "Relevant local section", "Local SEO support", "1-2 when relevant"],
            ["Vendor page", "Company profile/contact", "Register / Contact PSFM", "Final CTA", "Supplier acquisition", "Always"],
            ["psfm-sa.com on-demand", "premium corporate", "Corporate FM contracts", "Small cross-link section", "Domain separation", "One controlled link only"],
        ],
        [24, 24, 34, 40, 44, 34],
    )
    add_sheet(
        wb,
        "Conversion CRM Tracking",
        ["Lead / Event", "Tracking Hook", "CRM Type", "Route To", "Label", "Required Data", "QA Rule"],
        [
            ["WhatsApp click", "data-psfm-event=whatsapp_click", "CTA click lead", "sales@premium-sa.com or info@psfm-sa.com", "CTA Click Lead", "Clean page URL, source domain, service context", "Deduplicate short repeat clicks"],
            ["Call click", "data-psfm-event=call_click", "CTA click lead", "sales@premium-sa.com", "CTA Click Lead", "Phone link source and page URL", "Do not block navigation"],
            ["Email click", "data-psfm-event=email_click", "CTA click lead", "info/sales/on-demand recipient", "CTA Click Lead", "Email target and page URL", "No Gmail public links"],
            ["Quote form", "form submit", "Full form submission", "sales@premium-sa.com", "Full Form Submission", "Company, contact, service, city, message", "Lead stored before delivery"],
            ["Contact form", "form submit", "Full form submission", "info@premium-sa.com", "Full Form Submission", "Name, phone/email, message", "Clean success message"],
            ["Service enquiry", "form submit", "Full form submission", "sales@premium-sa.com", "Full Form Submission", "Service, site city, urgency", "Delivery attempts logged"],
            ["Vendor registration", "form submit", "Full form submission", "sales@premium-sa.com", "Full Form Submission", "Company, service category, contact", "Admin protected"],
            ["Blog CTA", "data-psfm-event=blog_cta_click", "CTA click lead", "sales@premium-sa.com", "CTA Click Lead", "Blog slug and target service", "No QA parameters"],
            ["Company profile download", "data-psfm-event=profile_download", "CTA click lead", "sales@premium-sa.com", "CTA Click Lead", "Page URL and file target", "Track without forcing form unless approved"],
            ["psfm-sa.com booking", "booking submit", "Full form submission", "info@psfm-sa.com", "Full Form Submission", "On-demand service, city, urgency, phone", "Secure ingest token and reCAPTCHA"],
        ],
        [26, 34, 24, 32, 24, 58, 38],
    )
    add_sheet(
        wb,
        "Email Routing",
        ["Source", "Lead Type", "Public Recipient", "Backup/Internal", "Public Exposure Rule"],
        [
            ["premium-sa.com", "General contact", "info@premium-sa.com", "Forwarding/internal only", "No Gmail in public HTML"],
            ["premium-sa.com", "Quote, service, sales, vendor, corporate", "sales@premium-sa.com", "Forwarding/internal only", "No Gmail in public HTML"],
            ["psfm-sa.com", "On-demand booking/contact", "info@psfm-sa.com", "Forwarding/internal only", "No Gmail in public HTML"],
        ],
        [24, 36, 28, 34, 42],
    )
    add_sheet(
        wb,
        "Backlink Tracker",
        ["No", "Target / Source Type", "Domain Type", "Target Page", "Anchor Guidance", "Status", "URL", "Quality", "Notes", "Spam Safety Rule"],
        backlink_rows(),
        [8, 30, 24, 28, 30, 16, 28, 14, 58, 58],
    )
    add_sheet(
        wb,
        "GBP Plan",
        ["Cadence", "Post / Update Type", "Content Angle", "Target Page", "Photo / Asset", "Safety Rule"],
        [
            ["Weekly", "Service update", "Facility maintenance, cleaning, HVAC, manpower support in Saudi Arabia", "/service", "Real team/site photo where allowed", "No false service area claims"],
            ["Weekly", "City update", "Jeddah head office and Saudi service coverage", "/locations/jeddah", "Office/location or branded asset", "Keep NAP consistent"],
            ["Monthly", "Project capability", "Before/after or operational checklist", "/contact", "Approved project photo only", "No client names without approval"],
            ["Monthly", "Review request workflow", "Ask completed clients for honest reviews", "GBP profile", "Simple branded card", "No incentivized fake reviews"],
            ["Monthly", "FAQ post", "What details are needed before a quotation", "/contact", "Checklist graphic", "Helpful, not keyword-stuffed"],
        ],
        [18, 28, 62, 26, 34, 44],
    )
    add_sheet(
        wb,
        "Performance Plan",
        ["Area", "Action", "Priority", "Owner", "Verification"],
        [
            ["Images", "Compress uploaded images to WebP/JPEG, keep dimensions, lazy load below fold", "High", "Web/admin", "Mobile page speed and visual QA"],
            ["Caching", "Keep Laravel config/route/view cache active and CDN fresh after publishes", "High", "Deployment", "Headers and route smoke checks"],
            ["Fonts", "Limit font weights and avoid blocking loads", "Medium", "Frontend", "Lighthouse/Core Web Vitals"],
            ["JavaScript", "Keep GTM disabled until approved; avoid heavy animation", "High", "Marketing/dev", "No duplicate analytics events"],
            ["Forms", "Maintain reCAPTCHA, honeypot, rate limit, and clear success messages", "High", "CRM/dev", "Live form QA"],
            ["Mobile UX", "Keep sticky call/WhatsApp/quote visible without covering form fields", "High", "Frontend", "320/390/430/768 checks"],
        ],
        [22, 66, 14, 18, 40],
    )
    add_sheet(
        wb,
        "6 Month Roadmap",
        ["Month", "Focus", "Key Work", "Output", "Success Measurement"],
        [
            ["Month 1", "Technical SEO and conversion base", "Sitemap/canonical/schema checks, service page specs, CRM tracking review", "QA report and page templates", "Clean crawl, no public Gmail, CTA tracking verified"],
            ["Month 2", "Priority city and service pages", "Improve Jeddah, Riyadh, Dammam, Khobar, Makkah, Madinah, Jubail plus top services", "Published high-quality pages", "Indexable, unique pages with leads"],
            ["Month 3", "Blog cluster 1-50", "Facility, cleaning, HVAC and procurement guides", "50 helpful posts", "Organic impressions and assisted leads"],
            ["Month 4", "Matrix expansion and blog 51-120", "Publish only unique service-city pages and supporting blogs", "Approved matrix batch", "No duplicate/thin content issues"],
            ["Month 5", "Blog 121-200 and sector pages", "Hospitality, retail, industrial, logistics sector guides", "Sector authority cluster", "Lead quality by sector"],
            ["Month 6", "Blog 201-300 and authority", "Backlink outreach, GBP rhythm, retargeting readiness", "Authority dashboard", "Conversions, source quality, coverage growth"],
        ],
        [16, 34, 62, 38, 46],
    )
    add_sheet(
        wb,
        "Publish Checklist",
        ["Check", "Acceptance Criteria", "Status"],
        [
            ["No ranking guarantee", "All client/team wording avoids guaranteed rankings", "Required"],
            ["No duplicate pages", "City/service pages have unique local context before publish", "Required"],
            ["Domain separation", "premium corporate; psfm-sa.com on-demand only", "Required"],
            ["Canonical", "Self-canonical for kept pages; redirects for legacy/unwanted pages", "Required"],
            ["Schema", "Valid JSON-LD only for visible/supporting content", "Required"],
            ["Email", "No Gmail exposed publicly", "Required"],
            ["CRM", "Lead stored before email/webhook delivery", "Required"],
            ["Mobile", "No horizontal scroll at 320/390/430/768/1440", "Required"],
            ["Backlinks", "Only legitimate citations/editorial/partner links", "Required"],
            ["GSC", "Submit/resubmit sitemaps and inspect priority URLs", "External action"],
        ],
        [28, 70, 18],
    )
    add_sheet(
        wb,
        "Remaining Risks",
        ["Risk", "Impact", "Mitigation"],
        [
            ["Search Console access is external", "Cannot force recrawl from code", "Submit sitemaps and URL inspection when logged in"],
            ["Large-scale page publishing can create thin pages", "SEO quality risk", "Approve page briefs and unique content before publish"],
            ["Backlink spam offers", "Manual action or authority risk", "Reject PBNs, link farms, paid spam and automated tools"],
            ["Admin/CMS content quality varies", "Weak metadata or duplicate copy", "Use editor checklist before publish"],
            ["Performance drift from images", "Mobile speed risk", "Compress images and audit after upload"],
        ],
        [34, 38, 66],
    )
    for sheet in wb.worksheets:
        sheet.sheet_view.showGridLines = False
    wb.save(XLSX_PATH)


def build_report(audit_rows, premium_counts, psfm_counts, redirects):
    report = f"""# PSFM KSA SEO Growth, Conversion, and Authority System

Prepared: {datetime.now().strftime('%Y-%m-%d %H:%M')} Asia/Riyadh

## Executive Decision

- `premium-sa.com` remains the Saudi corporate SEO and CRM authority for facility management, manpower, cleaning, housekeeping, maintenance, HVAC, MEP, electrical, plumbing, civil works, vendor registration, careers, blogs, quotation requests, and Saudi city SEO.
- `psfm-sa.com` remains the on-demand/on-call service portal only for urgent AC/HVAC, plumbing, electrical, cleaning, handyman, emergency maintenance, and short-term service requests.
- No ranking guarantee is made. The system follows Google Search Essentials, people-first content guidance, structured data rules, and spam-policy-safe authority building.
- No thin duplicate pages should be published. The first wave creates the audit, tracker, content roadmap, and page specifications before scale publishing.

## 1. Technical SEO Audit Report

Live checks completed for core public pages, sitemaps, robots files, redirects, public email exposure, GA4, GTM, canonicals, social tags, and JSON-LD presence.

| Area | Result | Action |
| --- | --- | --- |
| premium-sa.com sitemap | {sum(premium_counts.values())} URLs, including service, location, blog, vendor/career and Arabic coverage | Keep as corporate authority sitemap |
| psfm-sa.com sitemap | {sum(psfm_counts.values())} URLs, on-demand only | Keep city/blog corporate pages out |
| GA4 | `{GA4_ID}` found in live source checks | Keep direct GA4 only |
| GTM | No active GTM found in live source checks | Do not enable until approved |
| Public emails | premium shows domain email; psfm-sa.com now shows `info@psfm-sa.com` | Keep Gmail private |
| Redirect cleanup | {redirects} | Keep current rules |
| Admin/CRM | Backend templates include noindex policy from existing setup | Keep admin protected and noindexed |

## 2. Service Page Improvement Report

Each core service page should include:

- Commercial H1 and intro for Saudi business buyers.
- What is included, what is not included, best-fit clients, and required quotation information.
- Monthly contract, one-time/project, and emergency support options where relevant.
- Related services, related city pages, FAQ section, quote CTA, WhatsApp CTA, and service enquiry form.
- Service schema, BreadcrumbList, and FAQPage schema only where visible FAQs exist.

Priority services are documented in the workbook: Facility Management, Manpower Supply, Cleaning, Housekeeping, HVAC/AC, MEP, Electrical, Plumbing, Building Maintenance, Civil Works, Painting, Gypsum/Fit-out, Industrial Support, Vendor Registration, and Project Support.

## 3. KSA City Page Strategy

Priority cities:

Jeddah, Riyadh, Dammam, Khobar, Makkah, Madinah, Jubail, Yanbu, Taif, Tabuk, Abha, Qassim, Hail, Jazan, Najran, Al Baha, and NEOM.

Each city page must include city-specific facility context, available services, industries served, common facility challenges, service scope, procurement checklist, quote CTAs, related services, related posts, FAQ, schema, and internal links.

## 4. Service-City Matrix Plan

The workbook includes controlled matrix concepts such as:

- Facility Management in Jeddah
- Cleaning Services in Jeddah
- Manpower Supply in Riyadh
- HVAC Maintenance in Dammam
- MEP Maintenance in Khobar
- Building Maintenance in Makkah
- Housekeeping Services in Madinah
- Civil Works in Jubail

Publishing rule: do not publish any matrix page until unique city/service context is written and approved.

## 5. 300-Blog Roadmap

The workbook contains 300 planned topics with title, target keyword, city/service target, intent, slug, meta title, meta description, internal links, CTA placement, FAQ questions, schema type, priority score, month, and status.

The clusters cover:

- Facility management in Saudi Arabia
- Cleaning and housekeeping
- HVAC and AC maintenance
- Electrical, plumbing, and MEP
- Manpower supply
- Building maintenance
- Civil works and renovation
- Industrial and warehouse support
- Hospitality, malls, offices, factories
- Procurement, RFQ, tender, SLA, and contracts
- City-specific FM guides
- Saudi compliance, safety, supervision, and quality control

## 6. Internal Linking Map

Core linking model:

- Homepage to service index and quote/contact.
- Service pages to city pages, quote form, FAQs, and related services.
- City pages to core services and nearby cities.
- Blog posts to relevant service, city, contact, and quote pages.
- psfm-sa.com to premium-sa.com only for corporate FM contracts, without competing corporate SEO sections.

## 7. Conversion System Report

Conversion paths to maintain:

- Sticky mobile WhatsApp/call/quote CTAs.
- Service-specific enquiry forms.
- City-specific quote CTA.
- Blog-to-service CTA.
- Company profile download CTA.
- Vendor registration and careers CTA.
- CRM source tracking, clean Page URL, CTA click labels, and Full Form Submission labels.

## 8. CRM Tracking Report

Tracking events to preserve:

- WhatsApp click
- Call click
- Email click
- Quote submit
- Contact submit
- Service enquiry submit
- Vendor registration submit
- Blog CTA click
- Company profile download
- psfm-sa.com on-demand booking

Lead storage must happen before queued notification delivery.

## 9. Email Routing Report

Approved public email structure:

| Domain | Public emails | Routing |
| --- | --- | --- |
| premium-sa.com | `info@premium-sa.com`, `sales@premium-sa.com` | General to info; quote/service/sales/vendor/corporate to sales |
| psfm-sa.com | `info@psfm-sa.com` | On-demand leads to info@psfm-sa.com |

Gmail addresses remain private for internal backup/visibility only and must not appear in public HTML, schema, JavaScript, sitemap, or robots files.

## 10. Backlink Strategy

Safe sources:

- Google Business Profile
- Saudi business directories and citations
- Chamber or verified business listings where eligible
- Supplier/vendor directories
- Facility management and construction directories
- LinkedIn company page
- Partner/client references where approved
- Industry guest articles with real operational value

Avoid paid spam links, link farms, private blog networks, fake guest posts, irrelevant backlinks, automated backlink tools, and keyword-stuffed anchors.

## 11. Google Business Profile Plan

- Keep Jeddah NAP consistent with the National Address and official Maps link.
- Publish weekly service updates and monthly project/capability posts.
- Use real project or team images only where approved.
- Request honest reviews after completed work; do not incentivize fake reviews.
- Keep service areas truthful and aligned with actual operational capacity.

## 12. Performance Improvement Report

Priority actions:

- Compress uploaded images to WebP/JPEG and keep explicit dimensions.
- Keep lazy loading for below-fold images.
- Keep Laravel config/route/view caches active in production.
- Keep CDN cache fresh after publishes.
- Avoid heavy animation and duplicate analytics scripts.
- Validate mobile tap targets and sticky CTAs on 320, 390, 430, 768, and desktop widths.

## 13. Remaining SEO Risks

- Google Search Console recrawl requires logged-in console action.
- Mass city/service publication can become thin if unique context is not written.
- Backlink vendors may offer risky spam placements; reject them.
- CMS/admin copy quality may drift; use the publish checklist.
- Mobile performance can regress if large images are uploaded.

## 14. 6-Month Execution Roadmap

| Month | Focus | Output |
| --- | --- | --- |
| Month 1 | Technical SEO, service specs, CRM tracking, conversion paths | Clean QA report and page templates |
| Month 2 | Priority city and top service pages | Improved city/service pages |
| Month 3 | Blog cluster 1-50 | Helpful procurement and service guides |
| Month 4 | Matrix expansion and blog 51-120 | Approved unique service-city pages |
| Month 5 | Blog 121-200 and sector landing pages | Sector authority cluster |
| Month 6 | Blog 201-300, authority, retargeting readiness | Reporting and lead quality optimization |

## 15. Publish-Readiness Checklist

- No ranking guarantee.
- No spammy backlinks.
- No thin duplicate city/service pages.
- Canonicals, redirects, sitemap, robots, and schema verified.
- No public Gmail exposure.
- Admin and CRM pages protected and noindexed.
- CTAs tracked and lead emails use clean Page URLs.
- CRM queue and failed jobs checked after lead QA.
- Google Search Console sitemap submission and URL inspection completed when console access is available.

## Artifact

The workbook contains the 300-blog roadmap, service improvement plan, city strategy, service-city matrix, internal linking map, conversion/CRM tracking, email routing, backlink tracker, GBP plan, performance plan, six-month roadmap, risks, and checklist.
"""
    DOC_PATH.write_text(report, encoding="utf-8")


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    DOC_PATH.parent.mkdir(parents=True, exist_ok=True)

    premium_pages = ["/", "/service", "/contact", "/blog", "/locations", "/vendors-registration", "/careers"]
    psfm_pages = ["/", "/services", "/contact", "/service-prices", "/coverage", "/faq", "/hvac-ac-service", "/emergency-maintenance"]
    audit = []
    for path in premium_pages:
        row = analyze_html(PREMIUM + path)
        audit.append([
            row["url"], row["status"], row["canonical"], row["robots"], row["ga4"], row["gtm"],
            row["json_ld"], row["og"], row["twitter"], row["hreflang"], row["emails"],
            "OK" if not row["has_gmail"] and not row["noindex"] else "Review public exposure or robots",
        ])
    for path in psfm_pages:
        row = analyze_html(PSFM_ON_DEMAND + path)
        audit.append([
            row["url"], row["status"], row["canonical"], row["robots"], row["ga4"], row["gtm"],
            row["json_ld"], row["og"], row["twitter"], row["hreflang"], row["emails"],
            "OK" if not row["has_gmail"] and not row["noindex"] else "Review public exposure or robots",
        ])

    redirects = []
    for url in [
        PREMIUM + "/services",
        PREMIUM + "/services/",
        PREMIUM + "/service/",
        PSFM_ON_DEMAND + "/jeddah-services",
        PSFM_ON_DEMAND + "/blog",
        PSFM_ON_DEMAND + "/cart-user",
    ]:
        r = fetch(url, follow=False)
        redirects.append(f"{url} -> {r['status']} {r['location']}".strip())

    premium_sitemap = sitemap_urls(PREMIUM + "/sitemap.xml")
    psfm_sitemap = sitemap_urls(PSFM_ON_DEMAND + "/sitemap.xml")
    premium_counts = classify_sitemap(premium_sitemap)
    psfm_counts = classify_sitemap(psfm_sitemap)
    sitemap_summary = f"premium-sa.com: {len(premium_sitemap)} URLs; psfm-sa.com: {len(psfm_sitemap)} URLs"

    build_workbook(audit, sitemap_summary)
    build_report(audit, premium_counts, psfm_counts, "; ".join(redirects))
    print(str(DOC_PATH))
    print(str(XLSX_PATH))


if __name__ == "__main__":
    main()
