# Work log: Look In Tyres (API, customer portal, admin, website)

Times are India time (IST). **Start** is when the task was asked for; **End** is when the change was
committed, answered, or verified on the server. Times marked ~ are estimates.

---

## Wednesday 16 December 2026

| # | Task | Start | End | Time taken | Status |
|---|------|-------|-----|-----------|--------|
| 1 | Shop slider managed in the admin (Settings → Slider): `shop_slides` table, picture per screen size (desktop, tablet, mobile), text over the picture from a text editor, text position and colour, on / off, drag to reorder; the 9 current slides loaded | — | — | — | Done locally (upload waiting for OK) |
| 2 | Live check: "Refused to apply style ... landing-CaWZHbpZ.css": `app`, `docs` and `landing` CSS files are missing on the server (404); the other 6 build files are there. The owner uploaded the 3 files by hand; all 3 checked (200, same checksum) | — | — | — | Live |
| 3 | One stylesheet for the whole app: `app`, `docs`, `landing` and the panel theme merged into `resources/css/app.css` (docs and error pages use `klever-navy` / `klever-dark`; fonts set on `<html>`; dark mode by the `.dark` class); login, admin login and 404 pages checked pixel by pixel against live | — | — | — | Done locally (upload waiting for OK) |
| 4 | Mobile app API (`/api/app/v1`): token login, profile, home, Shop banners, Shop list with filters, cart, checkout, orders and cancel, with the same rules as the customer portal; doc `MOBILE-API.md` in the project root | — | — | — | Done locally (upload waiting for OK) |
| 5 | Every dropdown is searchable: forms, table filters and dropdowns inside table rows (admin and portal) | — | — | — | Live |
| 6 | Admin menu: Products is its own header link after Customers; Feed renamed Settings (Brands, Locations, Slider); Feed Builds moved to System; "Shop slider" renamed "Slider" | — | — | — | Live |
| 7 | Item View pop-up: three columns, wider, without the null, empty, 0 and "-" values | — | — | — | Live |
| 8 | Store name instead of the store code everywhere a store is shown (Shop filter and stock hover, admin Products, reservations, export) | — | — | — | Live |
| 9 | Product API 1.3.0: `BRAND_NAME` (the brand's full name) on every product, next to `ITBRND` | — | — | — | Live |
| 10 | Dropdowns open without "Loading…" (options sent with the page); form pages 1024px wide, Cart 1280px | — | — | — | Live |
| 11 | `product_price_log` table: the feed build adds a row when a product's stock or a price changes, or the product is new; shown in Admin → System → Price log | — | — | — | Done locally (upload waiting for OK) |

---

## Monday 14 December 2026

| # | Task | Start | End | Time taken | Status |
|---|------|-------|-----|-----------|--------|
| 1 | Admin + portal tables on phones and tablets: rows stack, extra columns fold under the row; spare space removed; filter button moved; header menu centred | 11:02 | ~11:23 | ~21 min | Live |
| 2 | API fields page comment removed; "API logs" moved to the System menu; no sideways scroll in tables | 11:23 | ~11:42 | ~19 min | Live |
| 3 | Responsive check of 44 pages at 16 screen sizes (1920×1080 to 360×800) and fixes for every broken page | 11:42 | ~12:46 | ~1 h 4 min | Live |
| 4 | View pages on phones: value shown right after its label (all view pages, phones only) | 12:54 | ~14:23 | ~35 min of work (two rounds to agree the layout) | Live |
| 5 | Question: why is the site under so much load? Live measured at about 1.5 s per page; the load was the local checks | ~14:23 | ~14:30 | ~7 min | Answered |
| 6 | Feed builds on phones: an unfolded row no longer squeezes the columns | 14:31 | ~14:45 | ~14 min | Live |
| 7 | Other project (pitstoparabia, local only): mobile-tyre-fitting page now shows the content saved in the admin | 15:02 | ~15:20 | ~18 min | Local only, decision open |
| 8 | Admin dashboard: Stock on hold, Scheduler / Last build and Database size / API log rows sections switched off | 15:22 | ~15:30 | ~8 min | Live |
| 9 | Shop: Order Qty starts at 4 (not a limit; max qty per store unchanged) | 15:24 | ~15:35 | ~11 min | Live |
| 10 | Register form and My Profile: certificate upload sits under its number field | 16:00 | ~16:16 | ~16 min | Live |
| 11 | Admin dashboard: "Export report" button hidden | 17:03 | ~17:10 | ~7 min | Live |
| 12 | Order placed email to the customer with the admins on BCC; addresses from `.env` (`ORDER_MAIL_BCC`, `ORDER_MAIL_TO`) | 17:18 | ~17:35 | ~17 min | Live |
| 13 | Email to the customer when an admin changes the order status | 17:18 | ~17:35 | with #12 | Live |
| 14 | Order placed email shows the order status | 17:41 | ~17:42 | ~1 min | Live |
| 15 | Commit of the day's work (3 commits on `main`) and check that the server matches them (32 files) | 17:42 | ~17:50 | ~8 min | Done |
| 16 | Email to the admins when a customer cancels an order, with the reason | 17:50 | ~18:00 | ~10 min | Live, not committed |
| 17 | Local and live `.env` compared key by key (no secrets shown) | 18:14 | ~18:15 | ~1 min | Answered |
| 18 | API follows each company's stock locations and max qty per store (API version 1.2.0) | 18:15 | ~18:40 | ~25 min | Live, not committed |
| 19 | API max qty corrected to the Shop's rule: typed max, or 100 per store when the box is empty | 18:47 | ~19:08 | ~21 min | Live, not committed |
| 20 | This work log | 19:10 | ~19:15 | ~5 min | Done |

**Uploads:** 9 uploads to the server during the day, every file checked on the server afterwards. After each one the website, login, admin login and health URLs answered normally.

**Tests run:** full suite passed after the last change (457 tests).

**Open points:**
- Items 16, 18 and 19 are on the server but not committed to git yet.
- No real order email has been seen on the live server yet; a test order (place, change status, cancel) would confirm delivery.
- The API limits were checked by tests only; no real call was made on live (no live API key).
- The public `/docs` page is not rebuilt, so its changelog still shows 1.1.1.
- Live `.env`: `MAIL_FROM_NAME` is "Klever Item API" (local: "look in Tyres"); `ORDER_MAIL_BCC` / `ORDER_MAIL_TO` are not set, so admin copies go to `TO_MAIL` and `MAIL_CC`.
- Item 7: keep the admin content, copy the old design into it, or undo.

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
| 14 | Products: store columns unticked by default | 15:28 | 15:37 | 9 min | Live |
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
| 8 | Products → Edit: every product field editable except item code, description and stock | ~19:28 | 19:37 | ~9 min | Live |
| 9 | Work summary for the mail | 19:39 | ~19:42 | ~3 min | Done |

---

## Waiting for the owner's OK

- Import the 1,413 proposed product names into the **live** database (dry run first).
- Set `APP_NAME="Look In Tyres"` in the live `.env`.
