"""Subset font Bootstrap Icons untuk kebutuhan halaman Admin Quin Salon.

Membutuhkan fonttools + brotli (pip install fonttools brotli).
Jalankan ulang bila ada ikon bi-* baru yang dipakai di halaman admin.
"""
import os
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SOURCE_CSS = ROOT / "public/assets/admin/compiled/css/app.css"
SOURCE_FONT = ROOT / "public/assets/admin/compiled/fonts/bootstrap-icons.woff2"
OUTPUT_FONT = ROOT / "public/assets/admin/fonts/bootstrap-icons.woff2"

used = set()
for base in [ROOT / "resources/views/admin", ROOT / "resources/views/components/admin", ROOT / "app"]:
    for path in base.rglob("*"):
        if path.suffix in {".php", ".blade.php"} and path.is_file():
            used.update(re.findall(r"\bbi-([a-z0-9-]+)\b", path.read_text(encoding="utf-8", errors="ignore")))

css = SOURCE_CSS.read_text(encoding="utf-8")
mapping = {}
for match in re.finditer(r'\.bi-([a-z0-9-]+)::?before\{content:"(.)"\}', css):
    mapping[match.group(1)] = ord(match.group(2))
# sebagian versi memakai :before
for match in re.finditer(r'\.bi-([a-z0-9-]+):before\{content:"(.)"\}', css):
    mapping[match.group(1)] = ord(match.group(2))

codepoints = sorted({mapping[name] for name in used if name in mapping})
missing = sorted(name for name in used if name not in mapping)
if not codepoints:
    print("Tidak ada ikon yang ditemukan; subset dibatalkan.")
    sys.exit(1)

from fontTools import subset
from fontTools.ttLib import TTFont

options = subset.Options()
options.flavor = "woff2"
options.layout_features = []
options.name_IDs = ["*"]
options.notdef_outline = True
options.recalc_bounds = True
options.drop_tables += ["FFTM"]

font = TTFont(str(SOURCE_FONT))
subsetter = subset.Subsetter(options=options)
subsetter.populate(unicodes=codepoints)
subsetter.subset(font)
OUTPUT_FONT.parent.mkdir(parents=True, exist_ok=True)
font.flavor = "woff2"
font.save(str(OUTPUT_FONT))

print(f"Ikon terpakai: {len(used)}; glyph ditemukan: {len(codepoints)}; hilang: {missing or '-'}")
print(f"Ukuran font: {SOURCE_FONT.stat().st_size} -> {OUTPUT_FONT.stat().st_size} bytes")
