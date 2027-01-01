# analogouscolors.com — site code (public README draft v1)

[![official build](badges/official-build.svg)](#oss-announcement-trio-s8-制式)
[![source available](badges/source-available.svg)](#what-this-is)

> 状态：v1 转正（C32 · 01-01）。
> 边界一句：**content & data live in a private repo** — 本仓＝站点代码与工具面；
> 色名库/数据集/内容层与其同步管线不在本仓。

## What this is

The code behind [analogouscolors.com](https://analogouscolors.com): color-name
lookup, analogous/scheme generation, accessibility ratio tooling (WCAG 2.2 dual
ratio), CVD approximation, and small printable helpers. PHP + static build,
zero frameworks, zero trackers, zero cloud dependency.

## The honesty rules this code follows

- **Every judgement ships with its evidence.** Ratio tables show both text/UI
  dual lines; CVD simulations are labelled approximations (Viénot 1999), not audits.
- **We name what we don't know.** APCA negative-text limits are disclosed in-page;
  an annual standards-check line keeps currency honest.
- **Attribution stays in.** Third-party bits keep their licenses (e.g. `vendor/LICENSE.culori`);
  exported token JSON keeps attribution fields — we don't strip what others made.
- **Signed work means fixable work.** Releases carry checksums; if a number is wrong,
  the issue tracker is the correction channel (see OSS announcement trio below).

## Run it (dev)

```
php -S localhost:8080 -t src/          # site face (PHP 8.x)
# release gates live with the project tooling (private side)
```
Deployment config (`nginx/`) and the data/content layer are intentionally not
public here — ask before assuming you need them.

## OSS announcement trio (S8 制式)

1. **Forever free**: this code, under MIT, stays free. No feature will be pulled
   back behind a wall.
2. **What isn't in this repo**: the curated color-name dataset, print-ready
   content packs, and the QA ledger live in the private content repo — because
   curation labor lives there, not here.
3. **Official channel**: the site domain and this repository are the only
   authorized sources; release integrity is verifiable via the checksums shipped
   with each download pack (checksums shipped with each download pack).
