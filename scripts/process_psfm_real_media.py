from __future__ import annotations

import json
import shutil
from dataclasses import dataclass
from datetime import datetime
from pathlib import Path

from PIL import Image, ImageOps


ROOT = Path(__file__).resolve().parents[1]
SOURCE_DIR = Path(r"D:\All Flayer\work\new")
BACKUP_DIR = ROOT / "outputs" / f"psfm-real-media-backup-{datetime.now().strftime('%Y%m%d-%H%M%S')}"
MANIFEST_PATH = ROOT / "outputs" / "psfm-real-media-manifest.json"
TARGET_SIZE = 1200


@dataclass(frozen=True)
class MediaTarget:
    source: str
    filename: str
    folders: tuple[str, ...]
    alt: str
    focus_x: float = 0.5
    focus_y: float = 0.5


TARGETS = [
    MediaTarget("01 (1).jpeg", "psfm-facility-management-technical-team", ("media/service", "media/blog"), "PSFM technical team preparing facility management equipment"),
    MediaTarget("01 (2).jpeg", "psfm-mep-electrical-team-preparation", ("media/service", "media/blog"), "PSFM MEP and electrical support team preparing site materials"),
    MediaTarget("01 (24).jpeg", "psfm-manpower-supply-warehouse-team", ("media/service", "media/blog"), "PSFM manpower supply team coordinating warehouse site work", 0.5, 0.6),
    MediaTarget("01 (22).jpeg", "psfm-container-inspection-supervision", ("media/service", "media/blog"), "PSFM supervisor inspecting container logistics work", 0.5, 0.62),
    MediaTarget("01 (25).jpeg", "psfm-warehouse-logistics-support", ("media/service", "media/blog"), "PSFM warehouse and logistics manpower support", 0.5, 0.58),
    MediaTarget("01 (3).jpeg", "psfm-loading-unloading-container-support", ("media/service", "media/blog"), "PSFM loading and unloading support for container operations", 0.55, 0.72),
    MediaTarget("01 (4).jpeg", "psfm-industrial-container-logistics", ("media/service", "media/blog"), "PSFM industrial container logistics support", 0.55, 0.62),
    MediaTarget("01 (23).jpeg", "psfm-project-site-logistics-control", ("media/service", "media/blog"), "PSFM project site logistics and manpower coordination", 0.55, 0.5),
    MediaTarget("01 (19).jpeg", "psfm-cleaning-commercial-site", ("media/service", "media/blog"), "PSFM cleaning support for commercial office sites", 0.55, 0.54),
    MediaTarget("01 (20).jpeg", "psfm-commercial-office-cleaning", ("media/service", "media/blog"), "PSFM commercial office cleaning and hygiene support", 0.5, 0.42),
    MediaTarget("01 (26).jpeg", "psfm-housekeeping-retail-cleaning", ("media/service", "media/blog"), "PSFM housekeeping and cleaning support for managed facilities", 0.55, 0.5),
    MediaTarget("01 (10).jpeg", "psfm-hospitality-front-desk-cleaning", ("media/service", "media/blog"), "PSFM hospitality and front desk cleaning support", 0.58, 0.5),
    MediaTarget("01 (9).jpeg", "psfm-retail-cleaning-support", ("media/service", "media/blog"), "PSFM retail cleaning and housekeeping support", 0.58, 0.58),
    MediaTarget("01 (16).jpeg", "psfm-restaurant-facility-support", ("media/service", "media/blog"), "PSFM restaurant and food service facility support", 0.52, 0.5),
    MediaTarget("01 (17).jpeg", "psfm-civil-works-parking-support", ("media/service", "media/blog"), "PSFM civil works and parking facility maintenance support", 0.55, 0.55),
    MediaTarget("01 (18).jpeg", "psfm-maintenance-civil-parking-support", ("media/service", "media/blog"), "PSFM maintenance and civil parking support", 0.52, 0.62),
    MediaTarget("01 (2).jpeg", "psfm-project-hvac-maintenance-support-jeddah", ("media/project",), "PSFM HVAC maintenance support capability highlight in Jeddah"),
    MediaTarget("01 (19).jpeg", "psfm-project-cleaning-housekeeping-team-makkah", ("media/project",), "PSFM cleaning and housekeeping team capability highlight in Makkah"),
    MediaTarget("01 (24).jpeg", "psfm-project-manpower-supply-deployment-riyadh", ("media/project",), "PSFM manpower supply deployment capability highlight in Riyadh", 0.5, 0.6),
    MediaTarget("01 (1).jpeg", "psfm-project-electrical-maintenance-support-dammam", ("media/project",), "PSFM electrical maintenance support capability highlight in Dammam"),
    MediaTarget("01 (18).jpeg", "psfm-project-plumbing-building-maintenance-khobar", ("media/project",), "PSFM plumbing and building maintenance capability highlight in Khobar", 0.52, 0.62),
    MediaTarget("01 (17).jpeg", "psfm-project-civil-works-contracting-support-jeddah", ("media/project",), "PSFM civil works and contracting support capability highlight in Jeddah", 0.55, 0.55),
]


def focal_square_crop(image: Image.Image, focus_x: float, focus_y: float) -> Image.Image:
    width, height = image.size
    side = min(width, height)
    center_x = int(width * focus_x)
    center_y = int(height * focus_y)
    left = max(0, min(center_x - side // 2, width - side))
    top = max(0, min(center_y - side // 2, height - side))
    return image.crop((left, top, left + side, top + side))


def backup_existing(path: Path) -> None:
    if not path.exists():
        return

    relative = path.relative_to(ROOT)
    destination = BACKUP_DIR / relative
    destination.parent.mkdir(parents=True, exist_ok=True)
    shutil.copy2(path, destination)


def save_variants(source: Path, target_folder: Path, basename: str, focus_x: float, focus_y: float) -> dict[str, str]:
    target_folder.mkdir(parents=True, exist_ok=True)
    jpg_path = target_folder / f"{basename}.jpg"
    webp_path = target_folder / f"{basename}.webp"

    backup_existing(jpg_path)
    backup_existing(webp_path)

    with Image.open(source) as raw:
        image = ImageOps.exif_transpose(raw).convert("RGB")
        image = focal_square_crop(image, focus_x, focus_y)
        image = image.resize((TARGET_SIZE, TARGET_SIZE), Image.Resampling.LANCZOS)
        image.save(jpg_path, "JPEG", quality=84, optimize=True, progressive=True)
        image.save(webp_path, "WEBP", quality=78, method=6)

    return {
        "jpg": str(jpg_path.relative_to(ROOT)).replace("\\", "/"),
        "webp": str(webp_path.relative_to(ROOT)).replace("\\", "/"),
    }


def main() -> None:
    manifest: list[dict[str, object]] = []
    missing: list[str] = []

    for target in TARGETS:
        source = SOURCE_DIR / target.source
        if not source.exists():
            missing.append(str(source))
            continue

        outputs = []
        for folder in target.folders:
            paths = save_variants(source, ROOT / folder, target.filename, target.focus_x, target.focus_y)
            outputs.append({"folder": folder, **paths})

        manifest.append(
            {
                "source": str(source),
                "filename": target.filename,
                "alt": target.alt,
                "outputs": outputs,
            }
        )

    MANIFEST_PATH.parent.mkdir(parents=True, exist_ok=True)
    MANIFEST_PATH.write_text(
        json.dumps({"generated_at": datetime.now().isoformat(), "items": manifest, "missing": missing}, indent=2, ensure_ascii=False),
        encoding="utf-8",
    )

    if missing:
        raise SystemExit("Missing source images:\n" + "\n".join(missing))

    print(f"Processed {len(manifest)} media mappings.")
    print(f"Manifest: {MANIFEST_PATH}")
    if BACKUP_DIR.exists():
        print(f"Backup: {BACKUP_DIR}")


if __name__ == "__main__":
    main()
