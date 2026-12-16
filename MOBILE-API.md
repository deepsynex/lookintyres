# Look In Tyres: mobile app API

The API for the dealer mobile app. It does what the customer portal does on the web (login, Shop,
cart, checkout, orders, profile) and follows the same rules, because it runs the same code:
the same prices, the same stock per store, the same shared company cart.

- **Base URL:** `https://api.hditsolutions.com/api/app/v1`
- **Format:** JSON in, JSON out. Send `Accept: application/json` and, for bodies, `Content-Type: application/json`.
- **Login:** portal email + password gives a token. Send it on every other call as `Authorization: Bearer <token>`.
- **HTTPS only** on the live server.

This is a different API from the product feed API (`/api/v1`, `X-API-Key`), which is for integrations.

---

## 1. Conventions

### Success

Every answer is wrapped in `data`. Lists add `meta` with the paging.

```json
{
  "data": [ ... ],
  "meta": { "current_page": 1, "per_page": 20, "total": 134, "last_page": 7 }
}
```

### Errors

One format for every error. `details` is only there for validation errors and a few others.

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The email field is required.",
    "request_id": "0b5c0d0e-...",
    "details": { "email": ["The email field is required."] }
  }
}
```

| HTTP | `code` | When |
|---|---|---|
| 401 | `UNAUTHENTICATED` | No token, wrong token, expired token, or logged out. Show the login screen. |
| 401 | `INVALID_CREDENTIALS` | Wrong email or password at login. |
| 403 | `PENDING_APPROVAL` | The dealer registered and is waiting for approval. |
| 403 | `ACCOUNT_INACTIVE` | The user or the company was switched off. The token is deleted. |
| 404 | `NOT_FOUND` | Unknown endpoint, product, cart line or order. |
| 405 | `METHOD_NOT_ALLOWED` | Wrong HTTP method. |
| 409 | `ORDER_NOT_CANCELLABLE` | The order is no longer pending. |
| 422 | `VALIDATION_ERROR` | A field is missing or wrong; see `details` (field => messages). |
| 422 | `CART_NOT_UPDATED` | Not enough stock, or the item cannot be ordered. Show `message` to the user. |
| 422 | `ORDER_NOT_PLACED` | Empty cart, or stock / price changed since the cart was filled. Show `message`. |
| 429 | `TOO_MANY_ATTEMPTS` | Too many failed logins or reset requests; `details.retry_after` = seconds to wait. |
| 500 | `INTERNAL_ERROR` | Our side. Quote `request_id` to support. |

Every response carries an `X-Request-Id` header with the same id as `request_id`.

### Money and dates

- Amounts are numbers in AED (`"unit_price": 360`). Fields ending in `_label` are ready to show (`"AED 360"`).
- Dates are ISO 8601 with the time zone (`"2026-12-16T10:15:00+04:00"`).

---

## 2. Endpoints at a glance

| Method | Path | What |
|---|---|---|
| POST | `/auth/login` | Log in, get a token |
| POST | `/auth/forgot-password` | Email a reset link |
| POST | `/auth/logout` | Log this device out |
| GET | `/me` | The user and the company |
| PUT | `/me` | Update the profile |
| PUT | `/me/password` | Change the password |
| GET | `/home` | Dashboard cards, sales enquiry contacts, cart badge |
| GET | `/slider` | Shop banners |
| GET | `/filters` | Filter lists, cities, cancel reasons |
| GET | `/products` | The Shop list |
| GET | `/products/{code}` | One product |
| GET | `/cart` | The cart |
| POST | `/cart/items` | Add an item |
| PUT | `/cart/items/{id}` | Change a line's quantity |
| DELETE | `/cart/items/{id}` | Remove a line |
| DELETE | `/cart` | Empty the cart |
| GET | `/checkout` | Prefilled delivery details + the cart |
| POST | `/checkout` | Place the order |
| GET | `/orders` | Sales orders |
| GET | `/orders/{id}` | One order |
| POST | `/orders/{id}/cancel` | Cancel a pending order |

Only `/auth/login` and `/auth/forgot-password` work without a token.

---

## 3. Login

### POST `/auth/login`

| Field | Required | Notes |
|---|---|---|
| `email` | yes | The portal email. |
| `password` | yes | The portal password. |
| `device_name` | no | e.g. `"Pixel 8"`; shown nowhere yet, kept with the token. |

```json
{
  "data": {
    "token": "lit_app_Jx3...",
    "token_type": "Bearer",
    "user": {
      "id": 12, "name": "Sam Dealer", "first_name": "Sam", "last_name": "Dealer",
      "email": "sam@dealer.ae", "phone": "+97142263333", "whatsapp": "+971501234567",
      "timezone": null, "role": "owner", "is_owner": true
    },
    "company": {
      "id": 7, "code": "C0007", "name": "Dealer Tyres LLC", "emirate": "Dubai",
      "vat_number": "100...", "trade_license_number": "TL-9", "trade_license_expiry": "2028-01-31",
      "can_edit": true
    }
  }
}
```

- Keep the token in the device's secure storage. It is shown once; the server only keeps its hash.
- The token works until logout or a password change (unless `APP_TOKEN_DAYS` is set in `.env`).
- 5 failed logins for the same email from the same IP lock that pair for 15 minutes (`429`).

### POST `/auth/forgot-password`

Body: `{ "email": "sam@dealer.ae" }`. Always answers `200` with the same message, whether the email
has an account or not. The link in the email opens the web page where the new password is set.

### POST `/auth/logout`

No body. The token of this device stops working.

---

## 4. Profile

### GET `/me`

The same `user` and `company` objects as the login answer.

### PUT `/me`

| Field | Required | Notes |
|---|---|---|
| `first_name`, `last_name` | yes | Max 100. |
| `whatsapp`, `phone` | yes | Digits, spaces or `-`, optional `+` at the start, 7 to 20 characters. |
| `email` | yes | Must not belong to another user. |
| `timezone` | no | e.g. `"Asia/Dubai"`; empty = the server default. |
| `company_name`, `emirate`, `trade_license_number`, `trade_license_expiry` | owner: yes | Company details. Sent by a non-owner they are ignored. |
| `vat_number` | no | Owner only. |

`emirate` is one of: Abu Dhabi, Dubai, Sharjah, Ajman, Umm Al Quwain, Ras Al Khaimah, Fujairah.
`company.can_edit` tells the app whether to show the company fields as editable.

Not in the app API: uploading the VAT / trade license certificates (web portal only).

### PUT `/me/password`

Body: `current_password`, `password`, `password_confirmation`. Every other device of the user is
logged out; this one stays logged in.

---

## 5. Home

### GET `/home`

```json
{
  "data": {
    "cards": {
      "order_value": 12500.5, "order_value_label": "AED 12,500.50",
      "order_quantity": 48, "orders": 6,
      "saved": 0, "saved_label": "AED 0"
    },
    "sales_enquiry": {
      "phones": [ { "label": "DXB", "number": "04-2263333", "whatsapp": "97142263333" } ],
      "email": "info@lookintyre.com"
    },
    "cart_count": 2,
    "currency": "AED"
  }
}
```

The cards count every order of the company except cancelled ones.

### GET `/slider`

The banners set in Admin → Customers → Shop slider, in play order.

```json
{
  "data": [
    {
      "id": 1,
      "title": "Dunlop",
      "images": {
        "desktop": "https://.../images/shop-slider/dunlop.jpg",
        "tablet": "https://.../images/shop-slider/dunlop.jpg",
        "mobile": "https://.../images/shop-slider/uploads/abc.jpg"
      },
      "text_html": "<h2>Dunlop Tires - Lowest Price</h2><p>CHEAPEST PRICE IN UAE</p>",
      "text": "Dunlop Tires - Lowest Price CHEAPEST PRICE IN UAE",
      "text_position": "middle-left",
      "text_color": "light",
      "image_fit": "cover",
      "background_color": "#F7DD00"
    }
  ],
  "meta": { "interval_seconds": 5 }
}
```

- `images.tablet` / `images.mobile` fall back to the next bigger picture, so all three are always set.
- `text_html` is cleaned on the server (no scripts); `text` is the same words without tags. Both are `null` for a banner without text.
- `text_position` is `top|middle|bottom` + `-` + `left|center|right`. `text_color` is `light` (white text) or `dark`.

---

## 6. Shop

### GET `/filters`

Lists for the filter bar. They only hold values of products this user can order.

```json
{
  "data": {
    "brands": [ { "value": "BR", "label": "BRIDGESTONE" }, { "value": "CL,CON", "label": "CONTINENTAL" } ],
    "years": [ { "value": "2026", "label": "2026" } ],
    "origins": [ { "value": "JAPAN", "label": "JAPAN" } ],
    "offers": [ { "value": "with", "label": "With Offer" }, { "value": "without", "label": "Without Offer" } ],
    "locations": [ { "value": "001", "label": "001 · MAIN WAREHOUSE IND#10" } ],
    "sorts": [ { "value": "code", "label": "Code" }, { "value": "price", "label": "Unit Price" } ],
    "cities": [ "Abu Dhabi", "Dubai", "Sharjah" ],
    "cancel_reasons": [ "Ordered by mistake", "Wrong item or size", "Other" ]
  }
}
```

- Send a filter's `value` back as it is. A brand value can hold several codes (`"CL,CON"`).
- `brands`, `years`, `origins` or `offers` is `null` when that column is hidden for the company: hide the filter.

### GET `/products`

| Query | Notes |
|---|---|
| `keyword` | Every word must match (description, code, brand). A tyre size typed any way (`205/55R16`, `205 55 16`, `2055516`) matches that size. |
| `brand`, `year`, `origin`, `location` | A `value` from `/filters`. |
| `offer` | `with` or `without`. |
| `sort` | `code`, `name`, `size`, `price`, `origin`, `brand`, `year`, `offer`, `stock`; prefix `-` for descending (`-price`). |
| `page` | From 1. |
| `per_page` | 1 to 100, default 20. |

```json
{
  "data": [
    {
      "code": "A1",
      "name": "MIC 205/55R16 91V PILOT SPORT 5",
      "description": "MIC 205/55R16 91V PILOT SPORT 5",
      "size": "205/55R16",
      "brand_code": "MIC", "brand": "MICHELIN",
      "origin": "FRANCE", "year": "2026", "offer": null,
      "unit_price": 360, "unit_price_label": "AED 360", "currency": "AED", "tax_percent": 5,
      "stock": 10,
      "stores": [ { "code": "001", "name": "MAIN WAREHOUSE IND#10", "quantity": 4 }, { "code": "002", "name": "WAREHOUSE H 19", "quantity": 6 } ],
      "in_cart": 0,
      "can_order": true,
      "max_quantity": 10,
      "default_quantity": 4,
      "extra": {}
    }
  ],
  "meta": { "current_page": 1, "per_page": 20, "total": 134, "last_page": 7 }
}
```

- Only products the user can order are listed: stock above 0 at the company's stores, brand not switched off.
- `name` is the proposed product name when the admin set one, else the description.
- `unit_price` is the company's price (the admin picks which price a company sees).
- `stock` is what the user sees: each store counts up to the company's max qty, less what open orders and carts hold, **the user's own cart too**. So `max_quantity` is how many more can be added now.
- `default_quantity` is where the quantity picker starts (4, or less when fewer are left). It is not a limit.
- `in_cart` is the quantity already in the cart.
- `extra` holds other product fields ticked for the company (e.g. `PACKING`).
- A field is `null` (and `stores` is empty) when its column is hidden for the company.

### GET `/products/{code}`

One product in the same shape. `404` when the user cannot order it.

---

## 7. Cart

The cart belongs to the **company**: every user of the company sees the same cart, on the web and
in the app. A line holds its quantity from other customers for `hold_minutes`.

Every cart call answers with the whole cart:

```json
{
  "data": {
    "items": [
      {
        "id": 31, "code": "A1", "name": "MIC 205/55R16 91V PILOT SPORT 5", "description": "MIC 205/55R16 91V PILOT SPORT 5",
        "quantity": 4, "max_quantity": 10, "available": true,
        "unit_price": 360, "unit_price_label": "AED 360", "tax_percent": 5,
        "line_subtotal": 1440, "line_tax": 72, "line_total": 1512, "line_subtotal_label": "AED 1,440",
        "stores": [ { "code": "001", "name": "MAIN WAREHOUSE IND#10", "quantity": 4 } ]
      }
    ],
    "count": 1,
    "subtotal": 1440, "tax": 72, "total": 1512,
    "subtotal_label": "AED 1,440", "tax_label": "AED 72", "total_label": "AED 1,512",
    "vat_label": "VAT(5%)",
    "currency": "AED",
    "hold_minutes": 60
  }
}
```

- `max_quantity` of a line is the most the user may set it to.
- `available: false` means the stock went down below the line's quantity: ask the user to lower it before checkout.

| Call | Body | Notes |
|---|---|---|
| GET `/cart` | | |
| POST `/cart/items` | `code`, `quantity` | Adds to the line if the item is already in the cart. `201`. More than is left is refused (`422 CART_NOT_UPDATED`, e.g. "Not enough items for sale. Only 1 left (39 already in your cart)."), not cut down. |
| PUT `/cart/items/{id}` | `quantity` | 1 to the line's `max_quantity`; above it: `422` with `details.max_quantity`. |
| DELETE `/cart/items/{id}` | | |
| DELETE `/cart` | | Empties the cart. |

---

## 8. Checkout

### GET `/checkout`

```json
{
  "data": {
    "delivery": {
      "delivery_first_name": "Sam", "delivery_last_name": "Dealer", "delivery_company": "Dealer Tyres LLC",
      "delivery_mobile": "+971501234567", "delivery_email": "sam@dealer.ae", "shipping_city": "Dubai",
      "shipping_address": null, "shipping_complete_address": null, "customer_notes": null
    },
    "cities": [ "Abu Dhabi", "Dubai", "Sharjah", "Ajman", "Umm Al Quwain", "Ras Al Khaimah", "Fujairah" ],
    "cart": { }
  }
}
```

`delivery` is the form filled in from the profile; send it back (edited) to place the order.

### POST `/checkout`

| Field | Required | Notes |
|---|---|---|
| `delivery_first_name`, `delivery_last_name` | yes | Max 60. |
| `delivery_mobile` | yes | Phone format as in the profile. |
| `delivery_email` | yes | |
| `delivery_company` | no | Max 150. |
| `shipping_city` | yes | One of `cities`. |
| `shipping_address` | yes | "Location". Max 255. |
| `shipping_complete_address` | no | Apartment, unit. Max 500. |
| `customer_notes` | no | Delivery instructions. Max 2000. |

Answers `201` with the full order (section 9) plus `message`. The cart is emptied, the stock is held
for the order, and the "order placed" email goes to the customer.

Prices and stock are checked again at this moment. If something changed: `422 ORDER_NOT_PLACED`
with a message such as "#A1: only 2 available now. Please change the quantity."

---

## 9. Orders

Every user of the company sees all the company's orders.

### GET `/orders`

| Query | Notes |
|---|---|
| `invoice` | Part of the order number. |
| `city` | A delivery city from `meta.cities`. |
| `status` | `pending`, `confirmed`, `processing`, `completed`, `cancelled`. |
| `sort` | `order_number`, `order_date`, `total`, `status`; prefix `-` for descending. Default: newest first. |
| `page`, `per_page` | `per_page` 1 to 100, default 20. |

```json
{
  "data": [
    {
      "id": 88, "order_number": "ORD-2026-00088", "order_date": "2026-12-16T10:15:00+04:00",
      "status": "pending", "status_label": "Pending",
      "payment_status": "unpaid", "payment_status_label": "Unpaid",
      "city": "Dubai", "total": 1512, "total_label": "AED 1,512", "currency": "AED",
      "can_cancel": true
    }
  ],
  "meta": {
    "current_page": 1, "per_page": 20, "total": 6, "last_page": 1,
    "cities": [ "Dubai", "Sharjah" ],
    "statuses": [ "pending", "confirmed", "processing", "completed", "cancelled" ]
  }
}
```

### GET `/orders/{id}`

The list fields plus:

```json
{
  "placed_by": { "name": "Sam Dealer", "email": "sam@dealer.ae" },
  "customer_notes": "Call first",
  "delivery": {
    "first_name": "Sam", "last_name": "Dealer", "company": "Dealer Tyres LLC", "mobile": "+971501234567",
    "email": "sam@dealer.ae", "city": "Dubai", "address": "Al Quoz 3", "complete_address": null
  },
  "items": [
    {
      "id": 140, "code": "A1", "name": "MIC 205/55R16 91V PILOT SPORT 5", "description": "MIC 205/55R16 91V PILOT SPORT 5",
      "quantity": 4, "unit_price": 360, "discount_amount": 0,
      "tax_percent": 5, "tax_amount": 72, "line_subtotal": 1440, "line_total": 1512,
      "status": "active",
      "stores": [ { "code": "001", "name": "MAIN WAREHOUSE IND#10", "quantity": 4 } ]
    }
  ],
  "totals": { "subtotal": 1440, "discount": 0, "tax": 72, "shipping": 0, "grand_total": 1512, "paid": 0, "due": 1512 },
  "updates": [
    { "date": "2026-12-16T10:15:00+04:00", "status": "pending", "by": "Sam Dealer (sam@dealer.ae)", "text": "Order placed by Sam Dealer (sam@dealer.ae)" }
  ]
}
```

- `stores` of a line: the stores its quantity is taken from.
- `updates`: status changes and comments the admin marked "Visible to customer", newest first; the last entry is always "order placed".

### POST `/orders/{id}/cancel`

Only while `can_cancel` is true (status `pending`).

| Field | Required | Notes |
|---|---|---|
| `reason` | yes | One of `cancel_reasons` from `/filters`. |
| `details` | when `reason` is `Other` | Max 500. |

Answers with the full order, now `cancelled`. The stock it held is free again at once and the admins
get an email with the reason. An order that is no longer pending: `409 ORDER_NOT_CANCELLABLE`.

---

## 10. A typical session

```text
POST /auth/login                      -> token
GET  /home, /slider, /filters         -> home screen
GET  /products?keyword=2055516        -> Shop
POST /cart/items {code, quantity}     -> cart
GET  /checkout                        -> prefilled form
POST /checkout {...delivery}          -> order
GET  /orders, /orders/{id}            -> order history
```

Example with curl:

```bash
curl -X POST https://api.hditsolutions.com/api/app/v1/auth/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"sam@dealer.ae","password":"...","device_name":"Pixel 8"}'

curl "https://api.hditsolutions.com/api/app/v1/products?brand=BR&sort=-price" \
  -H "Accept: application/json" -H "Authorization: Bearer lit_app_Jx3..."
```

---

## 11. Not in this API

These exist on the web portal only:

- New dealer registration (with certificate uploads).
- Uploading VAT / trade license certificates on the profile.
- Managing the company's other portal users.
- The API key, IP whitelist and API usage pages (they belong to the product feed API).
- Exporting the product list to Excel / CSV.

---

## 12. For the backend developer

| Part | Where |
|---|---|
| Routes | `routes/api.php` (prefix `app/v1`) |
| Controllers | `app/Http/Controllers/Api/App/` |
| Token check | `app/Http/Middleware/Api/AuthenticateAppToken.php` |
| Tokens | `app/Models/CompanyUserToken.php`, table `company_user_tokens` |
| Shop data (products, stock, filters) | `app/Support/ShopCatalog.php` |
| Cart and order rules (shared with the web) | `app/Support/Cart.php`, `app/Support/ReservedStock.php` |
| Tests | `tests/Feature/AppApiTest.php` |

- The token check signs the user in on the `company` guard for the request, so the portal's own classes work unchanged.
- `ShopCatalog` repeats the listing rules of the web Shop (`App\Portal\Pages\ProductBrowser`) without the Livewire table. A test compares both lists; change the two together.
- `.env` `APP_TOKEN_DAYS` (default 0 = no expiry) limits how long a login token works.
- Going live needs the migration `2026_12_16_130000_create_company_user_tokens_table`.
