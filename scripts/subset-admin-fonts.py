"""Siapkan font Admin (self-hosted) dari berkas font Customer yang sudah ada.

- Menyempitkan rentang sumbu variabel ke bobot yang benar-benar dipakai admin.
- Mematok sumbu optical size Fraunces agar ukuran berkas turun tanpa mengubah
  keluarga huruf, bobot, maupun cakupan karakter yang tersedia.
- Membutuhkan fonttools + brotli (pip install fonttools brotli).
"""
from pathlib import Path

from fontTools import subset
from fontTools.ttLib import TTFont
from fontTools.varLib.instancer import instantiateVariableFont

ROOT = Path(__file__).resolve().parent.parent
SOURCE_DIR = ROOT / "public/assets/customer/fonts"
TARGET_DIR = ROOT / "public/assets/admin/fonts"
TARGET_DIR.mkdir(parents=True, exist_ok=True)

JOBS = [
    ("jakarta-var.woff2", {"wght": (400, 800)}),
    ("fraunces-var.woff2", {"opsz": 24, "wght": (400, 800)}),
    ("fraunces-italic-var.woff2", {"opsz": 12, "wght": (400, 700)}),
]

for filename, pins in JOBS:
    source = SOURCE_DIR / filename
    target = TARGET_DIR / filename
    font = TTFont(str(source))
    unicodes = sorted(font.getBestCmap())

    options = subset.Options()
    options.flavor = "woff2"
    options.layout_features = []
    options.notdef_outline = True
    options.drop_tables += ["FFTM"]

    subsetter = subset.Subsetter(options=options)
    subsetter.populate(unicodes=unicodes)
    subsetter.subset(font)

    font = instantiateVariableFont(font, pins, inplace=True)
    font.flavor = "woff2"
    font.save(str(target))
    print(f"{filename}: {source.stat().st_size} -> {target.stat().st_size} bytes")
