from __future__ import annotations

import json
import os
from dataclasses import dataclass
from pathlib import Path

from PIL import Image, ImageOps


ROOT = Path(__file__).resolve().parents[1]
SOURCE_DIR = Path(os.environ.get("PSFM_REAL_IMAGE_SOURCE_DIR", Path("D:/") / "All Flayer" / "work" / "new"))
OUTPUT_SIZE = 1000


@dataclass(frozen=True)
class MediaTask:
    source: str
    basename: str
    directories: tuple[str, ...]
    center: tuple[float, float] = (0.5, 0.5)
    note: str = ""


TASKS: tuple[MediaTask, ...] = (
    MediaTask("01 (2).jpeg", "psfm-facility-management-technical-team", ("service", "blog"), (0.51, 0.53), "Facility management, technical manpower, MEP readiness"),
    MediaTask("01 (1).jpeg", "psfm-mep-electrical-team-preparation", ("service", "blog"), (0.49, 0.52), "Electrical and MEP team preparation"),
    MediaTask("01 (24).jpeg", "psfm-manpower-supply-warehouse-team", ("service", "blog"), (0.50, 0.56), "Manpower supply and warehouse support"),
    MediaTask("01 (25).jpeg", "psfm-industrial-container-logistics", ("service", "blog"), (0.50, 0.54), "Industrial and container logistics support"),
    MediaTask("01 (23).jpeg", "psfm-warehouse-logistics-support", ("service", "blog"), (0.50, 0.50), "Warehouse and logistics coordination"),
    MediaTask("01 (22).jpeg", "psfm-loading-unloading-container-support", ("service", "blog"), (0.50, 0.56), "Loading, unloading, and container support"),
    MediaTask("01 (10).jpeg", "psfm-cleaning-commercial-site", ("service", "blog"), (0.58, 0.50), "Commercial cleaning and glass/detail cleaning"),
    MediaTask("01 (9).jpeg", "psfm-housekeeping-retail-cleaning", ("service", "blog"), (0.58, 0.52), "Retail housekeeping and floor cleaning"),
    MediaTask("01 (19).jpeg", "psfm-commercial-office-cleaning", ("service", "blog"), (0.58, 0.52), "Office cleaning and commercial facility support"),
    MediaTask("01 (10).jpeg", "psfm-hospitality-front-desk-cleaning", ("service", "blog"), (0.58, 0.50), "Hospitality and reception area cleaning"),
    MediaTask("01 (10).jpeg", "psfm-retail-cleaning-support", ("service", "blog"), (0.58, 0.50), "Retail cleaning and customer-facing housekeeping"),
    MediaTask("01 (17).jpeg", "psfm-civil-works-parking-support", ("service", "blog"), (0.46, 0.55), "Civil works and parking support"),
    MediaTask("01 (18).jpeg", "psfm-maintenance-civil-parking-support", ("service", "blog"), (0.50, 0.56), "Building maintenance and civil support"),
    MediaTask("01 (16).jpeg", "psfm-restaurant-facility-support", ("service", "blog"), (0.48, 0.47), "Food-service and hospitality facility support"),
    MediaTask("01 (4).jpeg", "psfm-project-site-logistics-control", ("service", "blog"), (0.55, 0.62), "Night logistics and site coordination"),
    MediaTask("01 (3).jpeg", "psfm-container-inspection-supervision", ("service", "blog"), (0.50, 0.56), "Container inspection and supervisor coordination"),
    MediaTask("01 (2).jpeg", "psfm-project-hvac-maintenance-support-jeddah", ("project",), (0.51, 0.53), "Project highlight: HVAC maintenance support Jeddah"),
    MediaTask("01 (10).jpeg", "psfm-project-cleaning-housekeeping-team-makkah", ("project",), (0.58, 0.50), "Project highlight: cleaning and housekeeping Makkah"),
    MediaTask("01 (24).jpeg", "psfm-project-manpower-supply-deployment-riyadh", ("project",), (0.50, 0.56), "Project highlight: manpower supply deployment Riyadh"),
    MediaTask("01 (1).jpeg", "psfm-project-electrical-maintenance-support-dammam", ("project",), (0.49, 0.52), "Project highlight: electrical maintenance Dammam"),
    MediaTask("01 (18).jpeg", "psfm-project-plumbing-building-maintenance-khobar", ("project",), (0.50, 0.56), "Project highlight: plumbing and building maintenance Khobar"),
    MediaTask("01 (17).jpeg", "psfm-project-civil-works-contracting-support-jeddah", ("project",), (0.46, 0.55), "Project highlight: civil works and contracting Jeddah"),
)


def square_crop(image: Image.Image, center: tuple[float, float]) -> Image.Image:
    width, height = image.size
    side = min(width, height)
    center_x = max(0.0, min(1.0, center[0])) * width
    center_y = max(0.0, min(1.0, center[1])) * height
    left = int(round(center_x - side / 2))
    top = int(round(center_y - side / 2))
    left = max(0, min(left, width - side))
    top = max(0, min(top, height - side))
    return image.crop((left, top, left + side, top + side))


def save_image(image: Image.Image, directory: Path, basename: str) -> dict[str, str | int]:
    directory.mkdir(parents=True, exist_ok=True)
    output = image
    if max(output.size) > OUTPUT_SIZE:
        output = output.resize((OUTPUT_SIZE, OUTPUT_SIZE), Image.Resampling.LANCZOS)

    jpg_path = directory / f"{basename}.jpg"
    webp_path = directory / f"{basename}.webp"
    output.save(jpg_path, "JPEG", quality=84, optimize=True, progressive=True)
    output.save(webp_path, "WEBP", quality=78, method=6)

    return {
        "jpg": str(jpg_path.relative_to(ROOT)).replace("\\", "/"),
        "webp": str(webp_path.relative_to(ROOT)).replace("\\", "/"),
        "width": output.width,
        "height": output.height,
    }


def main() -> None:
    manifest: list[dict[str, object]] = []

    for task in TASKS:
        source = SOURCE_DIR / task.source
        if not source.exists():
            raise FileNotFoundError(f"Missing source image: {source}")

        with Image.open(source) as raw:
            image = ImageOps.exif_transpose(raw).convert("RGB")
            cropped = square_crop(image, task.center)

            outputs = {}
            for directory in task.directories:
                outputs[directory] = save_image(cropped, ROOT / "media" / directory, task.basename)

        manifest.append({
            "source": task.source,
            "basename": task.basename,
            "directories": task.directories,
            "center": task.center,
            "note": task.note,
            "outputs": outputs,
        })

    manifest_path = ROOT / "outputs" / "psfm-real-media-manifest.json"
    manifest_path.parent.mkdir(parents=True, exist_ok=True)
    manifest_path.write_text(json.dumps(manifest, indent=2), encoding="utf-8")
    print(f"Generated {len(manifest)} media crops. Manifest: {manifest_path}")


if __name__ == "__main__":
    main()
