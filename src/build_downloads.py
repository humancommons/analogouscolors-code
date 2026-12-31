#!/usr/bin/env python3
"""Generate versioned, linkable data downloads from the TSV master files."""
from __future__ import annotations

import csv
import hashlib
import json
import math
import re
import zipfile
from collections import defaultdict
from datetime import date
from pathlib import Path

from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill
from openpyxl.utils import get_column_letter

ROOT = Path(__file__).resolve().parents[1]
DB = ROOT / "database"
OUT = ROOT / "src" / "downloads"
VERSION = "v1.0"
UPDATED = "2026-12-04"
SITE = "https://www.analogouscolors.com"
SITE_URL = SITE + "/"
DOWNLOAD_PAGE = f"{SITE}/downloads/"


def rows(name: str) -> tuple[list[str], list[dict[str, str]]]:
    with (DB / name).open(encoding="utf-8-sig", newline="") as f:
        r = csv.DictReader(f, delimiter="\t")
        return list(r.fieldnames or []), list(r)


colors_cols, colors = rows("colors.tsv")
names_cols, names = rows("color_names.tsv")
rel_cols, relations = rows("color_relations.tsv")
url_cols, url_hex = rows("url-hex.tsv")
lang_cols, langs = rows("langs.tsv")
redir_cols, redirects = rows("redirects.tsv")
schema_cols, schema = rows("schema.tsv")
active_langs = [r["code"] for r in langs if r.get("status", "active") == "active"]

names_by_hex: dict[str, dict[str, list[dict[str, str]]]] = defaultdict(lambda: defaultdict(list))
canonical_by_hex_lang: dict[tuple[str, str], str] = {}
for n in names:
    names_by_hex[n["hex"]][n["lang"]].append(n)
    if n.get("is_canonical") == "1":
        canonical_by_hex_lang[(n["hex"], n["lang"])] = n["name"]

relations_by_hex: dict[str, list[dict[str, str]]] = defaultdict(list)
for r in relations:
    relations_by_hex[r["hex"]].append(r)

LICENSE = f"""Analogous Colors data downloads ({VERSION})
Generated: {UPDATED}
Source: {DOWNLOAD_PAGE}

License
- Data: Creative Commons Attribution 4.0 International (CC BY 4.0).
- Code snippets (CSS/SCSS/Tailwind/Android/Swift): MIT License.
- Required attribution: "Analogous Colors — {DOWNLOAD_PAGE}" (single line, same URL as Source above; no duplicate credit lines).

Data sources
- W3C CSS Color 4 standard names and values.
- Analogous Colors curated legacy name database and historical URL map.
- OKLab/OKLCH conversions and WCAG contrast ratios are computed from the
  published formulas; they are device-independent approximations.

Notes
- HEX values are lowercase six-digit values without '#'.
- Language codes follow the site's 24 active language directories.
- CMYK values are approximations; use an ICC profile for print production.
"""


def sha256(path: Path) -> str:
    h = hashlib.sha256()
    with path.open("rb") as f:
        for chunk in iter(lambda: f.read(1024 * 1024), b""):
            h.update(chunk)
    return h.hexdigest()


def slugify(value: str) -> str:
    value = value.lower().strip()
    value = re.sub(r"[^a-z0-9]+", "-", value)
    return value.strip("-") or "color"


def write_tsv_csv(path: Path, header: list[str], records: list[dict[str, str]]) -> None:
    # 老板 12-24 常令：下载件自带官网——CSV 走首行注释（TSV 同位）；注释行含 URL＋许可，与 citation 合并去重
    with path.open("w", encoding="utf-8", newline="") as f:
        if path.suffix == ".csv":
            f.write(f"# Analogous Colors - {SITE_URL} (CC BY 4.0; details: {DOWNLOAD_PAGE})\n")
        w = csv.DictWriter(f, fieldnames=header, lineterminator="\n")
        w.writeheader()
        for row in records:
            w.writerow({k: row.get(k, "") for k in header})


def write_json(path: Path, payload: object) -> None:
    path.write_text(json.dumps(payload, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")


def zip_write(path: Path, items: dict[str, Path | str | bytes]) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    with zipfile.ZipFile(path, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as z:
        for arcname, value in items.items():
            if isinstance(value, Path):
                z.write(value, arcname)
            elif isinstance(value, str):
                z.writestr(arcname, value.encode("utf-8"))
            else:
                z.writestr(arcname, value)


# ---------- OKLab palette calculations, matching src/lib/color.php ----------
def hex2rgb(hex_value: str) -> tuple[int, int, int]:
    h = hex_value.lstrip("#").lower()
    return int(h[0:2], 16), int(h[2:4], 16), int(h[4:6], 16)


def rgb2hex(r: int, g: int, b: int) -> str:
    return "{:02x}{:02x}{:02x}".format(max(0, min(255, round(r))), max(0, min(255, round(g))), max(0, min(255, round(b))))


def srgb_to_linear(c: int) -> float:
    c /= 255.0
    return c / 12.92 if c <= 0.04045 else ((c + 0.055) / 1.055) ** 2.4


def linear_to_srgb(c: float) -> int:
    v = c * 12.92 if c <= 0.0031308 else 1.055 * (c ** (1 / 2.4)) - 0.055
    return max(0, min(255, round(v * 255)))


def rgb_to_oklch(r: int, g: int, b: int) -> tuple[float, float, float]:
    lr, lg, lb = srgb_to_linear(r), srgb_to_linear(g), srgb_to_linear(b)
    l = 0.4122214708 * lr + 0.5363325363 * lg + 0.0514459929 * lb
    m = 0.2119034982 * lr + 0.6806995451 * lg + 0.1073969566 * lb
    s = 0.0883024619 * lr + 0.2817188376 * lg + 0.6299787005 * lb
    l_, m_, s_ = l ** (1 / 3), m ** (1 / 3), s ** (1 / 3)
    L = 0.2104542553 * l_ + 0.7936177850 * m_ - 0.0040720468 * s_
    a = 1.9779984951 * l_ - 2.4285922050 * m_ + 0.4505937099 * s_
    bb = 0.0259040371 * l_ + 0.7827717662 * m_ - 0.8086757660 * s_
    C = math.sqrt(a * a + bb * bb)
    H = math.degrees(math.atan2(bb, a))
    return L, C, H + 360 if H < 0 else H


def oklch_to_hex(L: float, C: float, H: float) -> str:
    H %= 360
    rad = math.radians(H)
    a, bb = C * math.cos(rad), C * math.sin(rad)
    l_ = L + 0.3963377774 * a + 0.2158037573 * bb
    m_ = L - 0.1055613458 * a - 0.0638541728 * bb
    s_ = L - 0.0894841775 * a - 1.2914855480 * bb
    l, m, s = l_ ** 3, m_ ** 3, s_ ** 3
    return rgb2hex(
        linear_to_srgb(4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s),
        linear_to_srgb(-1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s),
        linear_to_srgb(-0.0041960863 * l - 0.7034186147 * m + 1.7076147010 * s),
    )


def palette(hex_value: str) -> dict[str, object]:
    r, g, b = hex2rgb(hex_value)
    L, C, H = rgb_to_oklch(r, g, b)
    achromatic = C < 0.02
    if achromatic:
        analogous = [oklch_to_hex(x, 0, 0) for x in (0.99, 0.94, 0.88, 0.78, 0.66)]
    else:
        shifts = (-30, -15, 0, 15, 30)
        lightness = (0.02, 0.01, 0, -0.01, -0.02)
        analogous = [oklch_to_hex(L + lightness[i], C, H + d) for i, d in enumerate(shifts)]
    return {
        "hex": "#" + hex_value.upper(),
        "achromatic": achromatic,
        "analogous": analogous,
        "complementary": [hex_value, oklch_to_hex(max(0.1, L - 0.45), 0, 0) if achromatic else oklch_to_hex(L, C, H + 180)],
        "split": [] if achromatic else [hex_value, oklch_to_hex(L, C, H + 150), oklch_to_hex(L, C, H + 210)],
        "triadic": [] if achromatic else [hex_value, oklch_to_hex(L, C, H + 120), oklch_to_hex(L, C, H + 240)],
        "monochromatic": [
            oklch_to_hex(min(0.98, L + 0.18), C, H),
            oklch_to_hex(min(0.95, L + 0.09), C, H),
            hex_value,
            oklch_to_hex(max(0.15, L - 0.12), C, H),
            oklch_to_hex(max(0.10, L - 0.24), C, H),
        ],
    }


OUT.mkdir(parents=True, exist_ok=True)
manifest: list[dict[str, object]] = []

# 1. Master CSV / JSON
colors_csv = OUT / f"colors-{VERSION}.csv"
write_tsv_csv(colors_csv, colors_cols, colors)

color_records = []
for c in colors:
    hex_value = c["hex"]
    color_records.append({
        "hex": "#" + hex_value.upper(),
        "hex6": hex_value,
        "rgb": [int(c["rgb_r"]), int(c["rgb_g"]), int(c["rgb_b"])],
        "hsl": [int(c["hsl_h"]), int(c["hsl_s"]), int(c["hsl_l"])],
        "hsv": [int(c["hsv_h"]), int(c["hsv_s"]), int(c["hsv_v"])],
        "cmyk": [int(c["cmyk_c"]), int(c["cmyk_m"]), int(c["cmyk_y"]), int(c["cmyk_k"])],
        "oklch": [float(c["oklch_l"]), float(c["oklch_c"]), float(c["oklch_h"])],
        "family": c["family"],
        "lightness": c["lightness"],
        "w3c": c["is_w3c"] == "1",
        "source": c["source"],
        "confidence": c["confidence"],
        "contrast_white": float(c["contrast_white"]),
        "contrast_black": float(c["contrast_black"]),
        "recommended_text": c["recommended_text"],
        "names": {lang: [n["name"] for n in names_by_hex[hex_value].get(lang, [])] for lang in active_langs if names_by_hex[hex_value].get(lang)},
        "related": [r["related_hex"] for r in relations_by_hex[hex_value]],
    })
colors_json = OUT / f"colors-{VERSION}.json"
write_json(colors_json, {
    "version": VERSION,
    "updated": UPDATED,
    "license": "CC BY 4.0",
    "_source": SITE_URL,
    "attribution": "Analogous Colors — " + DOWNLOAD_PAGE,
    "count": len(color_records),
    "colors": color_records,
})

# 2. All language names
names_all_csv = OUT / f"color-names-all-{VERSION}.csv"
lang_html = {r["code"]: r["html_lang"] for r in langs}
expanded_names = []
for n in names:
    expanded_names.append({
        "hex": n["hex"], "lang": n["lang"], "html_lang": lang_html.get(n["lang"], n["lang"]),
        "name": n["name"], "is_canonical": n["is_canonical"], "source": n["source"],
        "confidence": n["confidence"], "status": n["status"],
    })
write_tsv_csv(names_all_csv, ["hex", "lang", "html_lang", "name", "is_canonical", "source", "confidence", "status"], expanded_names)

# 3. Language packs ZIP
lang_zip = OUT / f"color-names-{VERSION}.zip"
zip_items: dict[str, Path | str] = {
    "README.txt": LICENSE,
    "color-names-all.csv": names_all_csv,
    "colors.json": colors_json,
}
for lang in active_langs:
    subset = [n for n in expanded_names if n["lang"] == lang]
    lang_csv = OUT / f"_tmp-{lang}.csv"
    write_tsv_csv(lang_csv, ["hex", "name", "is_canonical", "source", "confidence", "status"], [
        {k: n[k] for k in ("hex", "name", "is_canonical", "source", "confidence", "status")} for n in subset
    ])
    zip_items[f"languages/{lang}.csv"] = lang_csv
    zip_items[f"languages/{lang}.json"] = json.dumps(
        {n["hex"]: n["name"] for n in subset if n["is_canonical"] == "1"}, ensure_ascii=False, indent=2
    )
zip_write(lang_zip, zip_items)
for p in OUT.glob("_tmp-*.csv"):
    p.unlink()

# 4. Developer formats ZIP
used_slugs: set[str] = set()
css_lines, scss_lines, tailwind_lines, android_lines, swift_lines = [], [], [], [], []
for c in color_records:
    hex_value = c["hex6"]
    base = slugify(c["names"].get("en", [hex_value])[0])
    slug = base
    if slug in used_slugs:
        slug = f"{base}-{hex_value}"
    used_slugs.add(slug)
    upper_hex = "#" + hex_value.upper()
    css_lines.append(f"  --color-{slug}: {upper_hex}; /* {c['names'].get('en', [hex_value])[0]} */")
    scss_lines.append(f'  "{slug}": {upper_hex},')
    tailwind_lines.append(f'    "{slug}": "{upper_hex}",')
    android_name = re.sub(r"[^a-z0-9_]", "_", slug)
    if android_name[0].isdigit():
        android_name = "ac_" + android_name
    android_lines.append(f'    <color name="{android_name}">{upper_hex}</color>')
    swift_name = "".join(part.capitalize() for part in slug.split("-"))
    if swift_name[0].isdigit():
        swift_name = "color" + swift_name
    swift_lines.append(f"    static let {swift_name} = UIColor(red: {c['rgb'][0] / 255:.3f}, green: {c['rgb'][1] / 255:.3f}, blue: {c['rgb'][2] / 255:.3f}, alpha: 1.0)")

dev_zip = OUT / f"css-colors-{VERSION}.zip"
zip_write(dev_zip, {
    "README.txt": LICENSE,
    "colors.css": f"/* Analogous Colors - {SITE_URL} (data CC BY 4.0, code MIT) */\n:root {\n" + "\n".join(css_lines) + "\n}\n",
    "colors.scss": f"// Analogous Colors - {SITE_URL} (data CC BY 4.0, code MIT)\n$analogous-colors: (\n" + "\n".join(scss_lines) + "\n);\n",
    "tailwind.preset.js": f"// Analogous Colors - {SITE_URL} (data CC BY 4.0, code MIT)\nmodule.exports = {{\n  theme: {{\n    extend: {{\n      colors: {{\n" + "\n".join(tailwind_lines) + "\n      }}\n    }}\n  }}\n}};\n",
    "android-colors.xml": "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n<!-- Analogous Colors - " + SITE_URL + " (data CC BY 4.0, code MIT) -->\n<resources>\n" + "\n".join(android_lines) + "\n</resources>\n",
    "swift-colors.swift": "// Analogous Colors - " + SITE_URL + " (data CC BY 4.0, code MIT)\nimport UIKit\n\nextension UIColor {\n" + "\n".join(swift_lines) + "\n}\n",
    "colors.json": colors_json,
})

# 5. Palette ZIP
palette_zip = OUT / f"palettes-{VERSION}.zip"
palette_items: dict[str, Path | str] = {"README.txt": LICENSE}
for c in color_records:
    hex_value = c["hex6"]
    p = palette(hex_value)
    palette_items[f"json/{hex_value}.json"] = json.dumps({"_source": SITE_URL, **p}, ensure_ascii=False, indent=2)
    css = [
        f"/* Analogous Colors palette for #{hex_value.upper()} - {SITE_URL} */",
        ":root {",
        f"  --base: #{hex_value.upper()};",
    ]
    for i, hx in enumerate(p["analogous"], 1):
        css.append(f"  --analogous-{i}: #{hx.upper()};")
    for i, hx in enumerate(p["monochromatic"], 1):
        css.append(f"  --step-{i}: #{hx.upper()};")
    css.append("}")
    palette_items[f"css/{hex_value}.css"] = "\n".join(css) + "\n"
zip_write(palette_zip, palette_items)

# 6. Legacy URL map
legacy_rows = []
for u in url_hex:
    lang = u["lang"]
    target_name = canonical_by_hex_lang.get((u["hex"], lang))
    if not target_name:
        continue
    target = "/" + ("" if lang == "en" else lang + "/") + target_name
    if "/" + u["slug"] == target:
        continue
    legacy_rows.append({"lang": lang, "old_url": "/" + u["slug"], "new_url": target, "hex": u["hex"], "source": "url-hex.tsv"})
for r in redirects:
    if r.get("status") == "pending":
        legacy_rows.append({"lang": r["lang"], "old_url": r["old_url"], "new_url": r["new_url"], "hex": r.get("old_hex", ""), "source": "redirects.tsv"})
legacy_csv = OUT / f"legacy-url-map-{VERSION}.csv"
write_tsv_csv(legacy_csv, ["lang", "old_url", "new_url", "hex", "source"], legacy_rows)

# 7. Family packs
families = sorted({c["family"] for c in colors if c["family"]})
family_files: list[Path] = []
for family in families:
    family_slug = slugify(family)
    subset = [c for c in color_records if c["family"] == family]
    if not subset:
        continue
    fam_csv = OUT / f"_tmp-family-{family_slug}.csv"
    write_tsv_csv(fam_csv, colors_cols, [c for c in colors if c["family"] == family])
    fam_json = OUT / f"_tmp-family-{family_slug}.json"
    write_json(fam_json, {"_source": SITE_URL, "version": VERSION, "family": family, "count": len(subset), "colors": subset})
    fam_css = OUT / f"_tmp-family-{family_slug}.css"
    lines = [f"/* Analogous Colors family: {family} - {SITE_URL} (data CC BY 4.0) */", ":root {"]
    for c in subset:
        lines.append(f"  --color-{slugify(c['names'].get('en', [c['hex6']])[0])}: #{c['hex6'].upper()};")
    lines.append("}")
    fam_css.write_text("\n".join(lines) + "\n", encoding="utf-8")
    fam_zip = OUT / f"family-{family_slug}-{VERSION}.zip"
    zip_write(fam_zip, {
        "README.txt": LICENSE,
        f"{family_slug}.csv": fam_csv,
        f"{family_slug}.json": fam_json,
        f"{family_slug}.css": fam_css,
    })
    family_files.append(fam_zip)
for p in OUT.glob("_tmp-family-*"):
    p.unlink()

# 8. Excel workbook
xlsx_path = OUT / f"analogous-colors-{VERSION}.xlsx"
wb = Workbook()
header_fill = PatternFill("solid", fgColor="1E40AF")
header_font = Font(color="FFFFFF", bold=True)
sheets: list[tuple[str, list[str], list[list[object]]]] = [
    ("Colors", colors_cols, [[c.get(k, "") for k in colors_cols] for c in colors]),
    ("Names", ["hex", "lang", "html_lang", "name", "is_canonical", "source", "confidence", "status"], [[n[k] for k in ("hex", "lang", "html_lang", "name", "is_canonical", "source", "confidence", "status")] for n in expanded_names]),
    ("Relations", rel_cols, [[r.get(k, "") for k in rel_cols] for r in relations]),
    ("WCAG", ["hex", "name_en", "contrast_white", "wcag_white", "contrast_black", "wcag_black", "recommended_text"], [[c["hex"], c["name_en"], c["contrast_white"], c["wcag_white"], c["contrast_black"], c["wcag_black"], c["recommended_text"]] for c in colors]),
    ("Legacy URLs", ["lang", "old_url", "new_url", "hex", "source"], [[r[k] for k in ("lang", "old_url", "new_url", "hex", "source")] for r in legacy_rows]),
    ("Schema", schema_cols, [[r.get(k, "") for k in schema_cols] for r in schema]),
]
wb.remove(wb.active)
# 老板 12-24 常令：下载件自带官网——XLSX 首表 About（自然位置：打开即见），含 URL＋许可单行不重复
ws_about = wb.create_sheet("About", 0)
ws_about.append(["Analogous Colors"]); ws_about.append([SITE_URL]); ws_about.append([f"License: CC BY 4.0 (data) / MIT (code) - {DOWNLOAD_PAGE}"]); ws_about.append([f"Generated: {UPDATED} · version {VERSION}"])
ws_about["A2"].hyperlink = SITE_URL; ws_about["A2"].font = Font(color="1E40AF", underline="single")
ws_about.column_dimensions["A"].width = 64
for title, header, records in sheets:
    ws = wb.create_sheet(title)
    ws.append(header)
    for cell in ws[1]:
        cell.fill = header_fill
        cell.font = header_font
    for record in records:
        ws.append(record)
    ws.freeze_panes = "A2"
    ws.auto_filter.ref = ws.dimensions
    for i, col in enumerate(header, 1):
        width = max(len(str(col)), *(len(str(r[i - 1])) for r in records[:200] if i - 1 < len(r))) if records else len(col)
        ws.column_dimensions[get_column_letter(i)].width = min(max(width + 2, 10), 42)
wb.save(xlsx_path)

# 9. Manifest for the download page
files = [
    ("colors-csv", "完整颜色数值表", "497 个颜色的 HEX/RGB/HSL/HSV/CMYK/OKLCH、色系、W3C 状态和 WCAG 对比度。", colors_csv, "CSV", "颜色数值 / HEX codes / color values"),
    ("colors-json", "完整颜色 JSON", "同一份数据的结构化版本，含 24 国名称与相近色关系，适合程序直接引用。", colors_json, "JSON", "color data API / JSON colors"),
    ("name-all", "24 国颜色名总表", f"{len(expanded_names)} 条颜色名记录，含语言、规范名、来源和校准状态。", names_all_csv, "CSV", "color names by language / 多语言颜色名"),
    ("name-pack", "多语言名字包", "24 种语言的独立 CSV/JSON，以及总表和 JSON，适合做本地化工具。", lang_zip, "ZIP", "language color names / 颜色名下载"),
    ("dev-pack", "开发者颜色变量包", "CSS variables、SCSS map、Tailwind preset、Android colors.xml、Swift UIColor。", dev_zip, "ZIP", "CSS color names / Tailwind colors / SCSS"),
    ("palettes", "全套配色方案", "497 个颜色的类似色、互补色、分裂互补、三角色和单色色阶，CSS + JSON。", palette_zip, "ZIP", "analogous colors / complementary colors / shades"),
    ("legacy", "历史 URL 映射表", "2090 条历史颜色 slug 与跳转目标，另含人工修正重定向。", legacy_csv, "CSV", "legacy URLs / color redirects"),
    ("excel", "Excel 多工作表工作簿", "Colors / Names / Relations / WCAG / Legacy URLs / Schema 六张表，适合真人直接筛选。", xlsx_path, "XLSX", "color values Excel / 色值表下载"),
]
for fam_zip in family_files:
    family = fam_zip.stem.replace(f"-{VERSION}", "").replace("family-", "")
    files.append((f"family-{slugify(family)}", f"{family} 色系包", f"{family} 色系的数值表、JSON 和 CSS 变量。", fam_zip, "ZIP", f"{family} color codes / {family} shades"))

manifest = []
for fid, title, description, path, fmt, keywords in files:
    manifest.append({
        "id": fid,
        "title": title,
        "description": description,
        "path": "/files/" + path.name,
        "format": fmt,
        "bytes": path.stat().st_size,
        "sha256": sha256(path),
        "updated": UPDATED,
        "version": VERSION,
        "keywords": keywords,
    })
write_json(OUT / "manifest.json", {
    "version": VERSION,
    "updated": UPDATED,
    "attribution": "Analogous Colors — " + DOWNLOAD_PAGE,
    "license": "CC BY 4.0 (data), MIT (code snippets)",
    "files": manifest,
})
print(f"Generated {len(manifest)} download files in {OUT}")
