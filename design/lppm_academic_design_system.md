---
name: "LPPM Academic"
description: "Modern, clean, and credible academic design system for research and community service grant portals (LPPM), built for high scannability and WCAG AA compliance."
---

## Overview

LPPM Academic is a modern, clean, and credible design system tailored for university research and community service grant portals (*Hibah Penelitian & Pengabdian Masyarakat*). It prioritizes high scannability, clear institutional authority, and effortless navigation for lecturers, researchers, and LPPM administrators.

The visual direction follows **Corporate / Modern Minimalism**: crisp white cards resting on a light slate canvas, structured typographic hierarchy with generous whitespace, and purposeful color coding for grant categories and application statuses. Every foreground-background pairing meets or exceeds WCAG AA contrast standards.

## Colors

The palette anchors institutional trust with **Deep Academic Navy** (`#0F294A`), guides researcher actions with **Teal Emerald** (`#0D9488`), and highlights pinned announcements and community service grants with **Amber Gold** (`#D97706`).

- **Primary (Deep Academic Navy `#0F294A`):** Used for top navigation headers, main page headings, admin sidebars, and primary action buttons.
- **Secondary / Accent (Teal Emerald `#0D9488`):** Used for grant call-to-action highlights, research category indicators, and active navigation links.
- **Highlight / Badge (Amber Gold `#D97706`):** Reserved for pinned important announcements (*pengumuman penting*) and community service (*pengabdian*) category indicators.
- **Grant Status Badges:** Semantic surface and text pairs for *Dibuka* (open), *Segera* (upcoming), and *Ditutup* (closed) states.
- **Surface & Background:** Crisp white (`#FFFFFF`) for primary cards and content surfaces, paired with light slate (`#F8FAFC`) for secondary page backgrounds and subtle borders (`#E2E8F0`).

```yaml
colors:
  primary: "#0F294A"
  on-primary: "#FFFFFF"
  primary-container: "#EBF1FF"
  on-primary-container: "#0F294A"
  secondary: "#0D9488"
  on-secondary: "#00201D"
  secondary-container: "#CCFBF1"
  on-secondary-container: "#003732"
  tertiary: "#D97706"
  on-tertiary: "#2F1500"
  tertiary-container: "#FEF3C7"
  on-tertiary-container: "#4D2600"
  status-open: "#DCFCE7"
  on-status-open: "#166534"
  status-upcoming: "#FEF3C7"
  on-status-upcoming: "#92400E"
  status-closed: "#F1F5F9"
  on-status-closed: "#475569"
  surface: "#FFFFFF"
  on-surface: "#0F172A"
  surface-secondary: "#F8FAFC"
  on-surface-secondary: "#334155"
  surface-container-low: "#FFFFFF"
  surface-container: "#F8FAFC"
  on-surface-container: "#0F172A"
  on-surface-variant: "#475569"
  outline: "#CBD5E1"
  outline-variant: "#E2E8F0"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

A dual-font pairing balances editorial authority with table legibility: **Plus Jakarta Sans** provides crisp geometric structure for headings and card titles, while **Inter** ensures high readability across body copy, metadata, and dense grant tables at a minimum body size of `14px`–`16px`.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 48px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

The layout uses a **Fixed-Max-Width Grid** (`1200px`–`1280px` max container) on desktop with a 12-column structure and `24px` gutters, collapsing cleanly to a single-column **Fluid Grid** on mobile (`16px`–`20px` page margins). Generous vertical breathing room separates major page sections: `64px`–`80px` on desktop and `40px` on mobile.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-mobile: 40px
  section: 64px
  section-lg: 80px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **Low-Contrast Outlines** and tonal surface separation rather than heavy drop shadows. White content cards (`#FFFFFF`) sit over a light slate page background (`#F8FAFC`), framed by subtle `1px` borders (`#E2E8F0`). Shadows are omitted on static cards and reserved only for floating dropdowns or modals.

## Shapes

Corner radii are crisp and approachable: cards use `rounded-xl` (`12px`), while interactive buttons, inputs, and table action controls use `rounded-lg` (`8px`). Status badges and category pills use `rounded-full` (`9999px`) for instant visual distinction.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 8px
  lg: 8px
  xl: 12px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are understated and responsive, reinforcing institutional clarity without distraction. Interactive hover and focus states settle within `120ms`, while drawers or panels enter smoothly over `220ms`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Formal yet approachable, clear, and institutional—written in standard Indonesian academic terminology (*Hibah Penelitian*, *Pengabdian Masyarakat*, *Skema Pendanaan*, *Batas Pengumpulan*).
- **Capitalisation:** Sentence case for body copy and descriptions; Title Case for navigation items, grant titles, and section headings.
- **Button and action labels:** Action-oriented verb phrases (*Ajukan Proposal*, *Unduh Panduan*, *Lihat Detail Skema*) rather than generic labels.
- **Numbers and dates:** Use `tabular-nums` for funding amounts (`Rp 75.000.000`), quotas, and deadlines (`31 Maret 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
