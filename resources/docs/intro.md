The **Look In Tyres Item API** gives you read-only access to the tyre catalogue, prices and stock.
The feed is refreshed about **every 30 minutes**; every response carries `feed_updated_at`.

<aside class="notice">Base URLs: <code>{BASE_URL}/api/v1</code> (all products) and <code>{BASE_URL}/api/v2</code> (products from 2015 onward) · All endpoints are <code>GET</code> · Responses are JSON (UTF-8) · Times are Asia/Dubai (+04:00) · Prices are in <b>AED</b>.</aside>

## API versions: v1 and v2

Both versions run side by side with the **same API key** and the same filters, search, sorting, paging and `fields=`.

| | `/api/v1/…` | `/api/v2/…` |
|---|---|---|
| Products (`/products`, `/products/{item_code}`, `/products/download`) | every year | only products from **2015 onward** (year = `ITSCAT`) |
| Stock (`/stock`, `/stock/{item_code}`) | every stock row | only rows of products from 2015 onward |
| `/filters`, `/me`, `/me/usage`, `/feed/status`, `/changelog`, `/health` | ✓ | same as v1 |

In v2 an older product returns `404 NOT_FOUND`. Example: `GET /api/v2/products?filter[brand]=MIC&filter[year]=2016-2020`.

## Your stock locations

If your account is limited to certain stock locations (warehouses), every endpoint shows only products stocked there,
only those stock rows, and the product's `STOCK` value is the stock at your locations. Other locations are not visible
(`filter[warehouse]` with a location outside your account returns nothing).

## Authentication

Send your API key in the `X-API-Key` header (or `Authorization: Bearer <key>`). **Keys are never accepted in the URL** — a request with `?api_key=` is rejected with `400 KEY_IN_URL`.
Your key is issued by Klever — contact support to get it or to have it regenerated. Regenerating stops the old key immediately.

## IP whitelisting

If IP restriction is on for your account, calls from other IPs get `403 IP_NOT_ALLOWED`. Single IPs, CIDR ranges (`203.0.113.0/24`) and IPv6 are supported. Contact support to change the list.

## Recommended sync: full catalogue download

To keep a full copy of the catalogue, call **`GET /api/v1/products/download`** about every 30 minutes. It returns one pre-built gzip file (`{"data":[…],"meta":{…}}`) with every item exactly as in the product file. Send the previous `ETag` in `If-None-Match` and you get `304 Not Modified` when nothing changed. Please don't page through `/products` to sync everything.

## Data: exactly as in the feed files

Every item is returned **exactly as it is in the product JSON file** — all keys, with their original names and values
(`ITCODE`, `ITDESC`, `ITBRND`, `ITCATE`, `SPRICE`, `WPRICE`, `STOCK`, …). Empty values stay as they are (`""` or `null`).
Stock endpoints return the rows of the stock file the same way (`ITCODE`, `STKLOC`, `STOCK`, …).
Use `fields=ITCODE,ITDESC,WPRICE` to receive only some keys (exact names).

```json
{"ITCODE":"0036","ITCATE":"2456018","ITGRP":"TYRE","ITBRND":"LFN","ITDESC":"LAUFEN 245/60R18 105T LD01-2024 S","STOCK":0,"SPRICE":270,"WPRICE":390,"ITORIGIN":"KOREA", …}
```

Per-warehouse stock: `GET /api/v1/stock/{item_code}` (all stock rows of one item) or `GET /api/v1/stock?filter[warehouse]=002`.

## Filtering

**Any key of the product file can be used by its own name**, exactly as it appears in the JSON
(case-sensitive): `filter[WPRICE][gte]=500`, `filter[ITBRND]=MIC`, `filter[ITDESC][like]=pilot`, `sort=-WPRICE`.
Numbers in the file compare as numbers, text compares as text. A key that is not in the file returns a `422` error.

These short names also work, each linked to a key of the product file. A short name whose key is not in
the current file matches nothing.

| Filter / sort name | JSON key | Type |
|---|---|---|
| `item_code` | `ITCODE` | text |
| `description` | `ITDESC` | text |
| `category`, `group` | `ITCATE`, `ITGRP` | text |
| `brand` | `ITBRND` | text — use `/filters` for the list of codes |
| `year` | `ITSCAT` | number — one year (`filter[year]=2026`) or a range (`filter[year]=2014-2016`, `filter[year][between]=2014,2016`, `filter[year][gte]=2020`) |
| `origin_code`, `origin` | `ITORGN`, `ITORIGIN` | text |
| `rim_size`, `width`, `ratio`, `diameter` | `ITSIZE`, `WIDTH`, `RATIO`, `DIAMETER` | text |
| `price`, `fitting_price` | `WEBPRICE`, `FITTPRICE` | number |
| `special_price`, `special_price_1` | `SPRICE`, `SPRICE1` | number |
| `rate`, `cost`, `margin_perc` | `RATE`, `WAVRG`, `PERC` | number |
| `offer` | `OFFER` | text |
| `stock` | sum of the stock file rows | number |

Operators, in any combination:

| Field type | Operators | Example |
|---|---|---|
| text | exact, any-of, `not`, `like`, `empty` | `filter[brand]=MIC,BR` · `filter[brand][not]=SM` · `filter[description][like]=pilot` |
| number | exact, `gt`, `gte`, `lt`, `lte`, `between`, `empty` | `filter[price][gte]=500&filter[price][lte]=1000` · `filter[price][between]=500,1000` |

Specials: `filter[in_stock]=1`, `filter[stock][gte]=4`, `filter[warehouse]=002,003` (only stock in those warehouses counts), `filter[size]=205/55R16`, `filter[offer][empty]=false` (has an offer), `search=turanza 205` (all words), `sort=-price,brand`, `fields=ITCODE,ITDESC`, `page`, `per_page` (max 500).

## Recipes

**205/55R16 in stock**
`GET /api/v1/products?filter[size]=205/55R16&filter[in_stock]=1&sort=price`

**Several brands, price 500–1000 AED, with an offer**
`GET /api/v1/products?filter[brand]=BR,MIC&filter[price][between]=500,1000&filter[offer][empty]=false`

`GET /api/v1/products?filter[year]=2014-2016` — products from 2014 to 2016 (any number filter accepts `from-to`, e.g. `filter[CPRICE1]=300-600`)

**Half-hourly sync**
```bash
curl -s -H "X-API-Key: $KEY" -H "If-None-Match: $LAST_ETAG" -D headers.txt \
     -o catalogue.json.gz "{BASE_URL}/api/v1/products/download"
# 304 = unchanged; 200 = gunzip catalogue.json.gz and replace your copy; save the new ETag
```

## Errors

Every error has the same shape, and every response has an `X-Request-Id` header — quote it when contacting support.

```json
{"error": {"code": "IP_NOT_ALLOWED", "message": "…", "request_id": "…"}}
```

| Status | Codes |
|---|---|
| 400 | `KEY_IN_URL` |
| 401 | `API_KEY_MISSING`, `API_KEY_INVALID` |
| 403 | `ACCOUNT_INACTIVE`, `CONTRACT_EXPIRED`, `IP_NOT_ALLOWED` |
| 404 | `NOT_FOUND` |
| 422 | `INVALID_FILTER` |
| 429 | `TOO_MANY_REQUESTS` (safety limit; use the full download for syncs) |
| 503 | `FEED_UNAVAILABLE` |

## Versioning

The major version is in the URL (`/api/v1`, `/api/v2`); the full version is in the `X-API-Version` header and `/me`. Additive changes (new fields, filters, endpoints) bump the minor version. `/v2` shows products from 2015 onward; `/v1` keeps every product and keeps running. Deprecated endpoints send `Deprecation`, `Sunset` and `Link` headers. See the [API changelog]({BASE_URL}/api/v1/changelog).

Support: **{SUPPORT_EMAIL}**
