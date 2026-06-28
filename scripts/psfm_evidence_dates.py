import os
from datetime import datetime
from pathlib import Path


EVIDENCE_DATE = os.environ.get("PSFM_EVIDENCE_DATE") or datetime.now().strftime("%Y%m%d")
BASE_EVIDENCE_DATE = os.environ.get("PSFM_BASE_EVIDENCE_DATE", "20260615")


def dated_name(template, date=None):
    return template.format(date=date or EVIDENCE_DATE)


def dated_path(directory, template, date=None):
    return Path(directory) / dated_name(template, date)


def first_existing_dated_path(directory, template, preferred_date=None, fallback_date=None):
    preferred = dated_path(directory, template, preferred_date or EVIDENCE_DATE)
    if preferred.exists():
        return preferred
    fallback = dated_path(directory, template, fallback_date or BASE_EVIDENCE_DATE)
    return fallback
