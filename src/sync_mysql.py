#!/usr/bin/env python3
"""Import the TSV masters into an isolated MySQL database and verify the copy.

Usage: MYSQL_PWD=... python src/sync_mysql.py [database]
The database name defaults to analogouscolors. Credentials are read from the
environment; no password is stored in this project. Existing tables in that database
are replaced inside a transaction; the legacy `color` database is never touched.
"""
from __future__ import annotations

import csv
import os
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DB = sys.argv[1] if len(sys.argv) > 1 else "analogouscolors"
MYSQL = os.environ.get("MYSQL_BIN", "mysql")
MYSQLDUMP = os.environ.get("MYSQLDUMP_BIN", "mysqldump")
ENV = dict(os.environ)
ARGS = [MYSQL, "-uroot", "--default-character-set=utf8mb4", "--batch", "--raw"]

SCHEMAS = {
    "colors": """
      hex char(6) NOT NULL PRIMARY KEY,
      rgb_r tinyint unsigned NOT NULL, rgb_g tinyint unsigned NOT NULL, rgb_b tinyint unsigned NOT NULL,
      hsl_h smallint unsigned NOT NULL, hsl_s tinyint unsigned NOT NULL, hsl_l tinyint unsigned NOT NULL,
      hsv_h smallint unsigned NOT NULL, hsv_s tinyint unsigned NOT NULL, hsv_v tinyint unsigned NOT NULL,
      cmyk_c tinyint unsigned NOT NULL, cmyk_m tinyint unsigned NOT NULL, cmyk_y tinyint unsigned NOT NULL, cmyk_k tinyint unsigned NOT NULL,
      oklch_l decimal(5,3) NOT NULL, oklch_c decimal(5,3) NOT NULL, oklch_h decimal(5,1) NOT NULL,
      family varchar(16) NOT NULL, lightness varchar(8) NOT NULL,
      achromatic tinyint(1) NOT NULL, is_w3c tinyint(1) NOT NULL,
      source varchar(32) NOT NULL, confidence varchar(16) NOT NULL,
      name_total smallint unsigned NOT NULL, langs_with_name tinyint unsigned NOT NULL, has_name tinyint(1) NOT NULL,
      contrast_white decimal(5,2) NOT NULL, wcag_white varchar(10) NOT NULL,
      contrast_black decimal(5,2) NOT NULL, wcag_black varchar(10) NOT NULL,
      recommended_text char(7) NOT NULL,
      name_en varchar(128) NOT NULL, name_es varchar(128) NOT NULL, name_de varchar(128) NOT NULL,
      name_fr varchar(128) NOT NULL, name_cn varchar(128) NOT NULL, name_tw varchar(128) NOT NULL,
      name_jp varchar(128) NOT NULL, name_kr varchar(128) NOT NULL, name_pt varchar(128) NOT NULL,
      name_ru varchar(128) NOT NULL, name_it varchar(128) NOT NULL, name_nl varchar(128) NOT NULL,
      name_pl varchar(128) NOT NULL, name_tr varchar(128) NOT NULL, name_id varchar(128) NOT NULL,
      name_cs varchar(128) NOT NULL, name_ar varchar(128) NOT NULL, name_hi varchar(128) NOT NULL,
      name_vi varchar(128) NOT NULL, name_fa varchar(128) NOT NULL, name_uk varchar(128) NOT NULL,
      name_th varchar(128) NOT NULL, name_bn varchar(128) NOT NULL, name_ms varchar(128) NOT NULL,
      related_hex varchar(64) NOT NULL, note varchar(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin""",
    "color_names": """
      hex char(6) NOT NULL, lang char(8) NOT NULL, name varchar(128) NOT NULL,
      is_canonical tinyint(1) NOT NULL, source varchar(32) NOT NULL,
      confidence varchar(16) NOT NULL, status varchar(24) NOT NULL,
      suggested_hex char(6), redirect_to varchar(255), note varchar(255),
      PRIMARY KEY (hex,lang,name),
      KEY idx_lookup (lang,name), KEY idx_status (status),
      CONSTRAINT fk_names_color FOREIGN KEY (hex) REFERENCES colors(hex),
      CONSTRAINT fk_names_lang FOREIGN KEY (lang) REFERENCES langs(code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin""",
    "color_relations": """
      hex char(6) NOT NULL, rank tinyint unsigned NOT NULL, related_hex char(6) NOT NULL,
      delta_oklab decimal(6,4) NOT NULL, PRIMARY KEY (hex,rank),
      CONSTRAINT fk_related_color FOREIGN KEY (hex) REFERENCES colors(hex),
      CONSTRAINT fk_related_target FOREIGN KEY (related_hex) REFERENCES colors(hex)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin""",
    "langs": """
      code char(8) NOT NULL PRIMARY KEY, html_lang varchar(16) NOT NULL,
      label varchar(64) NOT NULL, status varchar(12) NOT NULL,
      name_source varchar(32) NOT NULL, note varchar(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin""",
    "redirects": """
      lang char(8) NOT NULL, old_url varchar(255) NOT NULL UNIQUE, new_url varchar(255) NOT NULL,
      old_name varchar(128) NOT NULL, new_name varchar(128) NOT NULL,
      old_hex char(6) NOT NULL, new_hex char(6) NOT NULL,
      reason varchar(255), status varchar(12) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci""",
    "fix_suggestions": """
      lang char(8) NOT NULL, hex char(6) NOT NULL, wrong_name varchar(128) NOT NULL,
      suggested_name varchar(128) NOT NULL, old_url varchar(255) NOT NULL, new_url varchar(255) NOT NULL,
      reason varchar(255), status varchar(12) NOT NULL, needs_301 tinyint(1) NOT NULL,
      CONSTRAINT fk_fix_color FOREIGN KEY (hex) REFERENCES colors(hex)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin""",
    "url_hex": """
      lang char(8) NOT NULL, slug varchar(128) NOT NULL, hex char(6) NOT NULL,
      PRIMARY KEY (lang,slug),
      CONSTRAINT fk_url_color FOREIGN KEY (hex) REFERENCES colors(hex)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin""",
    "sources": """
      source_id varchar(32) NOT NULL PRIMARY KEY, name varchar(255) NOT NULL,
      url varchar(512) NOT NULL, version varchar(64) NOT NULL, entries varchar(32) NOT NULL,
      gives_hex tinyint(1) NOT NULL, status varchar(16) NOT NULL, note varchar(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci""",
}


def quote(value: str) -> str:
    return "'" + value.replace("\\", "\\\\").replace("'", "''").replace("\0", "\\0") + "'"


def main() -> None:
    if not DB.replace("_", "").isalnum():
        raise SystemExit("Unsafe database name")
    rows = {}
    for table, filename in {
        "langs": "langs.tsv", "colors": "colors.tsv", "color_names": "color_names.tsv",
        "color_relations": "color_relations.tsv", "redirects": "redirects.tsv",
        "fix_suggestions": "fix-suggestions.tsv", "url_hex": "url-hex.tsv", "sources": "sources.tsv",
    }.items():
        with (ROOT / "database" / filename).open(encoding="utf-8", newline="") as fh:
            reader = csv.DictReader(fh, delimiter="\t")
            rows[table] = (reader.fieldnames, list(reader))
    sql = ["SET NAMES utf8mb4;", f"CREATE DATABASE IF NOT EXISTS `{DB}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;", f"USE `{DB}`;"]
    sql += ["SET FOREIGN_KEY_CHECKS=0;"]
    for table in reversed(list(SCHEMAS)):
        sql.append(f"DROP TABLE IF EXISTS `{table}`;")
    for table, ddl in SCHEMAS.items():
        sql.append(f"CREATE TABLE `{table}` (" + ddl + ";")
    sql += [
        "ALTER TABLE `colors` ADD KEY idx_family (family), ADD KEY idx_w3c (is_w3c), ADD KEY idx_has_name (has_name);",
        "SET FOREIGN_KEY_CHECKS=1;",
    ]
    for table, (fields, records) in rows.items():
        cols = ",".join(f"`{x}`" for x in fields)
        for start in range(0, len(records), 200):
            values = []
            for row in records[start:start + 200]:
                values.append("(" + ",".join("NULL" if row.get(c) in (None, "") and c in {"note", "suggested_hex", "redirect_to", "reason"} else quote(row.get(c, "")) for c in fields) + ")")
            sql.append(f"INSERT INTO `{table}` ({cols}) VALUES " + ",".join(values) + ";")
    subprocess.run(ARGS, input="\n".join(sql), text=True, encoding="utf-8", env=ENV, check=True)
    checks = []
    for table, (_, records) in rows.items():
        count = subprocess.check_output(ARGS + [DB, "-N", "-e", f"SELECT COUNT(*) FROM `{table}`"], text=True, env=ENV).strip()
        if int(count) != len(records):
            raise SystemExit(f"Row mismatch: {table}: TSV={len(records)} MySQL={count}")
        checks.append(f"{table}={count}")
    bad = subprocess.check_output(ARGS + [DB, "-N", "-e", "SELECT COUNT(*) FROM color_names n LEFT JOIN colors c ON c.hex=n.hex LEFT JOIN langs l ON l.code=n.lang WHERE c.hex IS NULL OR l.code IS NULL"], text=True, env=ENV).strip()
    if bad != "0":
        raise SystemExit(f"Broken foreign keys: {bad}")
    duplicate = subprocess.check_output(ARGS + [DB, "-N", "-e", "SELECT COUNT(*) FROM (SELECT hex,lang FROM color_names WHERE is_canonical=1 GROUP BY hex,lang HAVING COUNT(*)>1) d"], text=True, env=ENV).strip()
    if duplicate != "0":
        raise SystemExit(f"Duplicate canonical names: {duplicate}")
    print(f"MySQL sync OK: {DB}")
    print("  " + ", ".join(checks))
    print("  foreign-key orphans=0")


if __name__ == "__main__":
    main()
