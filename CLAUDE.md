# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project overview

Hexabike is a single-page static landing site for a bicycle service shop based in Dublin, Ireland. The entire site lives in one file: `index.html`. There is no build step, no package manager, no framework, and no external CSS or JS files — open the file in a browser to preview.

## Architecture

Everything — HTML structure, CSS, and JavaScript — is co-located in `index.html`:

- **CSS** is in a `<style>` block in `<head>`. It is organized with comment banners (`/* ── Section ── */`) matching the HTML sections below.
- **Design tokens** are defined as CSS custom properties on `:root` (accent yellow `#F7C948`, dark backgrounds, typography families). All colors and font stacks reference these variables — never hardcode values.
- **Typography** uses two Google Fonts: `Barlow Condensed` (headings, `var(--fh)`) and `Inter` (body, `var(--fb)`).
- **Layout** uses CSS Grid for the services grid (4→2→1 col), about section (2→1 col), and contact section (2→1 col), with responsive breakpoints at 1024 px and 768 px.
- **JavaScript** (inline `<script>` at the bottom) handles two behaviors: mobile hamburger nav toggle, and scroll-based active link highlighting via `IntersectionObserver`.

## Page sections (in order)

| Section | ID | Notes |
|---|---|---|
| Navigation | `#nav` | Fixed, blur backdrop, collapses to hamburger on mobile |
| Hero | `#hero` | Full-viewport, decorative CSS-only background (grid lines, stripe, radial gradient) |
| Services | `#services` | 4-card grid with hover bottom-border animation |
| About | `#about` | Two-column with placeholder photo (emoji) and floating badge |
| Contact | `#contact` | Details column + map placeholder (replace `<div class="map-area">` with a real `<iframe>`) |
| Footer | `footer` | Simple one-liner bar |

## Real business data

**Brand:** Hexabike — bicycle service & repair, Warsaw, Poland  
**Email:** contact@hexabike.pl  
**Old site (reference):** https://hexabike.pl

### Locations

| Location | Address | Phone |
|---|---|---|
| Wilanów | Zdrowa 8, Warsaw | +48 607 528 739 |
| Ursynów Kabaty | Wąwozowa 2/1f, Warsaw | +48 221 263 583 |
| Ursynów Stokłosy | Pasaż Ursynowski 3, lokal U17, Warsaw | +48 607 528 739 |
| Mobile service | Covers all of Warsaw | +48 607 528 739 |

Opening hours:
- Kabaty: Mon–Fri 11:00–19:00, Sat 10:00–15:00
- Stokłosy: Mon–Fri 11:00–19:00, Sat 10:00–15:00
- Wilanów: Mon–Fri 9:00–10:00 + 19:30–21:00 (⚠️ confirm — may be drop-off/pickup windows only)
- Mobile: on demand

### Pending content from owner
- Opening hours per location
- Real photos (shop, mechanics, bikes)
- Confirmed service prices (currently EUR placeholders — should be PLN)
- Brand accent colour: **#F38E32** (orange) — replaces the placeholder yellow throughout
- CMS / hosting decision (leaning toward headless CMS, e.g. Contentful or Sanity)
