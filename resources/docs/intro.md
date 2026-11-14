The **Klever Item API** gives you read-only access to the tyre catalogue, prices and stock.
The feed is refreshed about **every 30 minutes**; every response carries `feed_updated_at`.

<aside class="notice">Base URL: <code>{BASE_URL}/api/v1</code> · All endpoints are <code>GET</code> · Responses are JSON (UTF-8) · Times are Asia/Dubai (+04:00) · Prices are in <b>AED</b>.</aside>

## Authentication

Send your API key in the `X-API-Key` header (or `Authorization: Bearer <key>`). **Keys are never accepted in the URL** — a request with `?api_key=` is rejected with `400 KEY_IN_URL`.
Owners can view, copy and regenerate the key in the **Klever Customer Portal** (`/portal`). Regenerating stops the old key immediately.

## IP whitelisting

If IP restriction is on for your account, calls from other IPs get `403 IP_NOT_ALLOWED`. Single IPs, CIDR ranges (`203.0.113.0/24`) and IPv6 are supported. Owners manage the list themselves in the portal (portal login itself is never IP-restricted).

## Recommended sync: full catalogue download

To keep a full copy of the catalogue, call **`GET /api/v1/products/download`** about every 30 minutes. It returns one pre-built gzip file (`{"data":[…],"meta":{…}}`) with exactly your account's fields. Send the previous `ETag` in `If-None-Match` and you get `304 Not Modified` when nothing changed. Please don't page through `/products` to sync everything.

## Fields

Which fields you receive depends on your account — see `GET /api/v1/me`. Requesting a field you don't have with `fields=` silently drops it; **filtering or sorting** on it returns `422 FIELD_NOT_ALLOWED`.

| Field | Type | Notes |
|---|---|---|
| `item_code` | string | Unique item code |
| `description` | string | As in the feed |
| `category`, `group` | string | e.g. `2055516`, `TYRE` |
| `brand` | string | Brand **code** exactly as in the feed (`BR`, `MIC`, `P`…). Use `/filters` for the list |
| `origin_code`, `origin` | string | e.g. `JP`, `JAPAN` |
| `rim_size`, `width`, `ratio`, `diameter` | string | Size parts; `null` when unknown |
| `price`, `fitting_price` | number | AED; `currency: "AED"` is added whenever a price is sent |
| `offer` | string | `null` when there is no offer |
| `total_stock` | number | Sum of all warehouses. **Can be negative** (sent as-is) |
| `stocks` | list | `[{"warehouse":"002","quantity":4}]` with `include=stocks` and on single-item endpoints |

Empty values are always `null`.

## Filtering

Any visible field can be filtered, in any combination:

| Field type | Operators | Example |
|---|---|---|
| text | exact, any-of, `not`, `like`, `empty` | `filter[brand]=MIC,BR` · `filter[brand][not]=SM` · `filter[description][like]=pilot` |
| number | exact, `gt`, `gte`, `lt`, `lte`, `between`, `empty` | `filter[price][gte]=500&filter[price][lte]=1000` · `filter[price][between]=500,1000` |

Specials: `filter[in_stock]=1`, `filter[stock][gte]=4`, `filter[warehouse]=002,003` (total_stock recalculated for those warehouses), `filter[size]=205/55R16`, `filter[offer][empty]=false` (has an offer), `search=turanza 205` (all words), `sort=-price,brand`, `fields=item_code,price`, `include=stocks`, `page`, `per_page` (max 500).

## Recipes

**205/55R16 in stock**
`GET /api/v1/products?filter[size]=205/55R16&filter[in_stock]=1&sort=price`

**Several brands, price 500–1000 AED, with an offer**
`GET /api/v1/products?filter[brand]=BR,MIC&filter[price][between]=500,1000&filter[offer][empty]=false`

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
| 403 | `ACCOUNT_INACTIVE`, `CONTRACT_EXPIRED`, `IP_NOT_ALLOWED`, `FIELD_NOT_ALLOWED` (stock endpoints) |
| 404 | `NOT_FOUND` |
| 422 | `FIELD_NOT_ALLOWED`, `INVALID_FILTER` |
| 429 | `TOO_MANY_REQUESTS` (safety limit; use the full download for syncs) |
| 503 | `FEED_UNAVAILABLE` |

## Versioning

The major version is in the URL (`/api/v1`); the full version is in the `X-API-Version` header and `/me`. Additive changes (new fields, filters, endpoints) bump the minor version; breaking changes only ship as a new `/v2`, and `/v1` keeps running for at least 6 months. Deprecated endpoints send `Deprecation`, `Sunset` and `Link` headers. See the [API changelog]({BASE_URL}/api/v1/changelog).

Support: **{SUPPORT_EMAIL}**
