# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Admitting clerks at Roxas Memorial Provincial Hospital (RMPH) working on hospital LAN desktop PCs, printing standard Letter/A4 admission packets and the patient's hospital card (`RMH-ADS-F02`).

## Product Purpose

Eliminate manual handwriting and re-typing of hospital admission forms by letting admitting clerks look up a patient by Hospital Number from iHOMIS, auto-fill all six official RMPH admitting forms, review or adjust admitting-desk details, and immediately print or export a formula-linked `.xlsx` packet.

## Positioning

A focused, read-only admitting-desk utility wired directly to RMPH's iHOMIS database (`homis`) that outputs print-accurate official forms (`RMH-ADS-F02`, `F04`, `F05`, `F06`, `F07`, `F11`)—including exact English and Hiligaynon text and hospital seals—without touching or risking live hospital database records.

## Operating Context

- **Environment:** Hospital LAN desktop workstations (Laragon Apache virtual host or local Laravel server) paired with Letter/A4 printers and Excel export workflows.
- **Workflow:** Enter Hospital Number (with or without 15-digit leading zeros) → verify auto-filled demographics and ward/room (editable override for bed/ward assignment) → fill admitting-desk details (Admitting Staff/Witness, Admission Date, Address/Puloy-an, Alternative Bed/Stretcher Location, optional Guardian) → preview individual forms or all 6 → print admission packet (`F04–F11`), print current tab / save PDF, or download `.xlsx`.
- **Official Forms Covered:**
  - `RMH-ADS-F04` (Rev No `00`) — Consent for Admission
  - `RMH-ADS-F05` (Rev No `00`) — Patient's Right (*Kinamatarong sang Pasyente*, 10 items)
  - `RMH-ADS-F06` (Rev No `00`) — Patient's Responsibilities (*Mga Responsibilidad sang Pasyente ukon Legal nga Manugtatap*, 12 items)
  - `RMH-ADS-F07` (Rev No `00`) — Pagsugot sa Alternatibo nga Akomodasyon
  - `RMH-ADS-F11` (Rev No `00`) — Kasugtanan sa Pagdulog
  - `RMH-ADS-F02` (Rev No `1`) — Patient's Hospital Card

## Capabilities and Constraints

- **Strictly read-only iHOMIS access:** Never write back to `homis` tables; enforce `SET SESSION TRANSACTION READ ONLY` and `SELECT`-only query validation (`config/ihomis_mapping.json`).
- **Flexible Hospital Number lookup:** Normalize raw inputs (e.g., `131506`) to match 15-digit zero-padded `hpercode` (`000000000131506`) as well as exact matches (`121425`).
- **Clinical & card formatting rules:** Display ages as `Y/O`, `M/O`, or `D/O`; auto-map single minors (`< 18` years) to `CHILD` civil status; format inline full names (`JEE ANTONETTE B. JOSEPH`), Title Case card names (`James Lebron`), ordinal admission dates (`2ND day of DECEMBER 2026`), and cleaned permanent addresses.
- **Print fidelity & Excel parity:** Printed forms must preserve single-page Letter/A4 layout, checkmarks (`✓`), Hiligaynon/English copy, and auto-ticked `F02` gender/civil status checkboxes; `.xlsx` exports must keep the `INPUT` sheet and 6 formula-linked sheets (`RMH-ADS-F04` through `RMH-ADS-F02`) with embedded logos.
- **Demo fallback mode:** `DB_MODE=demo` remains supported for offline testing/automated tests without live iHOMIS connectivity.
- **Undecided future scope:** User authentication/audit logging and additional `RMH-ADS` forms are not currently implemented and remain undecided.

## Brand Commitments

- **Institution:** Roxas Memorial Provincial Hospital (RMPH), Province of Capiz.
- **Required Seals & Markings:** Province of Capiz official seal (`public/assets/logo_capiz.jpg`) and RMPH PhilHealth Accredited seal (`public/assets/logo_rmph.jpg`) on every official form header.
- **Official Bilingual Copy:** Preserve verbatim English and Hiligaynon legal/consent wording and document numbers (`RMH-ADS-F02`, `F04`, `F05`, `F06`, `F07`, `F11`).

## Evidence on Hand

- Live read-only iHOMIS MySQL connection verified against `192.168.1.2:3306/homis`.
- Official form scans and CSV template specifications for all 6 `RMH-ADS` forms.
- Official seal assets in `public/assets/logo_capiz.jpg` and `public/assets/logo_rmph.jpg`.

## Product Principles

1. **Zero Risk to iHOMIS:** All database access is strictly read-only (`SELECT` + read-only transaction session); hospital production data is never mutated.
2. **Speed at the Admitting Desk:** A single Hospital Number lookup immediately populates all 6 forms with minimal manual typing and instant live preview.
3. **Print & Excel Fidelity First:** Official wording, seals, checkboxes, and single-page print margins take precedence over decorative UI flourishes.
4. **Resilient Real-World Data Handling:** Normalize leading zeros, messy address commas, missing ward assignments, and infant ages gracefully without breaking forms.
