# Work log: Look In Tyres (API, customer portal, admin, website)

Times are India time (IST). **Start** is when the task was asked for; **End** is when the change was
committed, answered, or verified on the server. Times marked ~ are estimates.

---

## Saturday 12 December 2026

| # | Task | Start | End | Time taken | Status |
|---|------|-------|-----|-----------|--------|
| 1 | Website footer: "Klever Tech Solutions" links to https://www.klever.ae/ | 10:38 | 10:41 | 3 min | Live |
| 2 | Admin + portal tables: filters and search stay in view under the header while scrolling (sticky) | 10:47 | 10:50 | 3 min | Live |
| 3 | Admin + portal: search box removed from the main header | ~10:49 | 10:51 | ~2 min | Live |
| 4 | Every table: search box and column button moved up to the right of the filter row | 10:52 | 10:55 | 3 min (+ checks on 4 pages) | Live |
| 5 | Question: is the feed built from the API or the JSON files? (answered) | 10:55 | 10:56 | 1 min | Answered |
| 6 | Live server switched to build the feed from the ERP API (ITMAST tyres + ITSTK); first API build checked on live | 10:56 | 11:03 | 7 min | **Live** |
| 7 | Feed fix: API download writes decimals as sent (228.78, not 228.7800000000000011…) | 11:01 | 11:03 | 2 min | Live |
| 8 | Upload to the server (first batch; stopped and merged into #11 when new changes came in) | 11:07 | 11:22 | 15 min | Replaced by #11 |
| 9 | Table rows shorter on every table (57 px → 37 px) | 11:17 | 11:22 | 5 min | Live |
| 10 | Admin Dashboard: From / To / Company / Endpoint / Country filter bar removed | ~11:18 | 11:22 | ~4 min | Live |
| 11 | Upload everything to the server: new stylesheet (765 KB) + manifest + 7 code files | 11:21 | 11:57 | 36 min (sending 11:23–11:57) | **Live**, all files checked |
| 12 | This work log | 11:35 | 11:40 | 5 min | Done |

**Leftover temporary files on the server removed. Live pages checked: website, admin and portal load normally.**

**Tests run:** tables, shop, feed API, charts, portal, admin panel: all passed.

**Why uploads take long:** the hosting cuts every FTP transfer at 16 KB, so files go up in 8 KB
pieces (a 765 KB stylesheet is about 94 pieces, about 20 minutes). Every file is checked by
checksum on the server afterwards.

---

## Friday 11 December 2026

| # | Task | Start | End | Time taken | Status |
|---|------|-------|-----|-----------|--------|
| 1 | Excel file of all products with every field, in one file | 11:23 | ~11:50 | ~27 min | Done |
| 2 | Smaller logo on phones (website, admin, portal) + Dealer Portal button fix on small phones | 11:50 | 12:07 | 17 min (incl. upload) | Live |
| 3 | Footer copyright shows the current year automatically | 12:13 | 12:13 | 1 min | Live |
| 4 | Real Facebook / Instagram / LinkedIn links in footer and Contact Us; Twitter removed | 12:38 | 12:39 | 2 min | Live |
| 5 | Admin + portal: menu moved from the sidebar to the header; menu centred | 12:42 | 12:49 | 7 min | Live |
| 6 | Edit My Profile: smaller text boxes; normal file upload for certificates | 12:51 | 12:54 | 3 min | Live |
| 7 | Order view: outer card removed; Row total value fixed | 14:02 | 14:07 | 5 min | Live |
| 8 | Companies list: filters shown above the table | 14:08 | 14:10 | 2 min | Live |
| 9 | Question: why "Popular Tyres" text is not in git (answered) | 14:13 | ~14:20 | ~7 min | Answered |
| 10 | Companies filters: narrower boxes on wide screens | 14:32 | 14:32 | 1 min | Live |
| 11 | Companies: unwanted filters removed | 15:14 | 15:17 | 3 min | Live |
| 12 | Every table: filters on one row in the table's top bar | 15:17 | 15:27 | 10 min | Live |
| 13 | Company stock locations open with nothing ticked when all stores are ticked | ~15:28 | 15:30 | ~2 min | Live |
| 14 | Feed → Products: store columns unticked by default | 15:28 | 15:37 | 9 min | Live |
| 15 | "Klever" replaced by "Look In Tyres" everywhere; version footer removed; site credit added | 15:45 | 15:50 | 5 min | Live |
| 16 | Upload to the server with favicon.ico (33 files, all checked) | 15:52 | ~16:40 | ~48 min | Live |
| 17 | Admin + portal: all custom CSS removed, Filament's own look with Tailwind only | 16:41 | 17:02 | 21 min | Live |
| 18 | Feed built from the ERP API (ITMAST?ITGRP=TYRE + ITSTK, 2,000 rows per page) instead of FTP files | 17:12 | 17:29 | 17 min (+ real API test builds) | Live since 12 Dec |
| 19 | Proposed product names imported from the mapped Excel file (TC Disc column): 1,413 names | ~17:15 | 17:29 | ~14 min | Done locally (live import waiting for OK) |
| 20 | Header menu centred again, with Tailwind classes | ~17:20 | 17:32 | ~12 min | Live |
| 21 | Every page (API docs, console) on Tailwind classes; Tailwind auto-generates from the whole app | ~17:30 | 17:37 | ~7 min | Live |
| 22 | Upload to the server (21 files + new CSS; docs page file failed, now in today's upload) | 18:42 | ~19:25 | ~43 min | Live |

---

## Thursday 10 December 2026

| # | Task | Start | End | Time taken | Status |
|---|------|-------|-----|-----------|--------|
| 1 | Cart holds stock: items in a cart reserve their quantity; adding more than is left shows a message | 11:30 | 12:44 | 1 h 14 min | Live |
| 2 | Enquiry pop-up: blank space above the message removed | 12:41 | 12:44 | 3 min | Live |
| 3 | Checkout: first name, last name and mobile side by side | ~12:40 | 12:44 | ~4 min | Live |
| 4 | Upload to the server | 12:43 | ~13:00 | ~17 min | Live |
| 5 | Admin dashboard shows each admin only the sections ticked for them | 19:09 | 19:27 | 18 min | Live |
| 6 | Stock locations, max qty and price set per company (not per user) | ~19:10 | 19:27 | ~17 min | Live |
| 7 | Shop description shows the proposed product name, else the description | ~19:15 | 19:27 | ~12 min | Live |
| 8 | Feed → Products → Edit: every product field editable except item code, description and stock | ~19:28 | 19:37 | ~9 min | Live |
| 9 | Work summary for the mail | 19:39 | ~19:42 | ~3 min | Done |

---

## Waiting for the owner's OK

- Import the 1,413 proposed product names into the **live** database (dry run first).
- Set `APP_NAME="Look In Tyres"` in the live `.env`.
