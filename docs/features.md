# Features — Omnichannel Commerce Platform

This is the complete feature list the system needs to meet the goals in [goal.md](goal.md).

**Priority legend**
- **P0 (MVP):** must exist for the first real launch (one branch, POS + online store working together).
- **P1:** needed soon after launch for daily operations to run smoothly.
- **P2:** growth and polish; it can wait.

**Surface legend:** `Admin` = backend panel · `POS` = cashier terminal · `API` = storefront REST API · `System` = background or infrastructure.

---

## 1. Authentication & Accounts

| # | Feature | Surface | Priority |
|---|---|---|---|
| 1.1 | Staff login with email / username / phone + password (session) | Admin, POS | P0 ✅ |
| 1.2 | Staff password reset & forced password change on first login | Admin | P0 |
| 1.3 | Customer registration & login with email or phone (Sanctum tokens) | API | P0 |
| 1.4 | Customer OTP login / phone verification (SMS) | API | P1 |
| 1.5 | Social login (Google / Facebook) for customers | API | P2 |
| 1.6 | Customer token revocation (logout, logout all devices) | API | P0 |
| 1.7 | Staff session timeout & "lock POS screen" with PIN | POS | P1 |
| 1.8 | Two-factor authentication for Super Admin | Admin | P2 |
| 1.9 | Login attempt throttling & lockout | Admin, API | P0 |
| 1.10 | Customer profile: name, phone, email, addresses, password change | API | P0 |
| 1.11 | Customer account deletion / data export request | API | P2 |

## 2. Roles, Permissions & Staff

| # | Feature | Surface | Priority |
|---|---|---|---|
| 2.1 | Staff roles via Spatie: Super Admin, Store Manager, Cashier (for staff accounts where `type = 'admin'`) | Admin | P0 |
| 2.2 | Granular permissions (e.g. `products.edit`, `refunds.approve`, `discount.manual`) | Admin | P0 |
| 2.3 | Staff CRUD: create, edit, deactivate, assign role | Admin | P0 |
| 2.4 | Assign staff to one or more branches | Admin | P0 |
| 2.5 | Per-role limits (e.g. max manual discount %, max refund amount) | Admin | P1 |
| 2.6 | Manager override: a manager enters a PIN to approve an action on a cashier's screen | POS | P1 |
| 2.7 | Custom roles created by Super Admin | Admin | P2 |

## 3. Branches, Channels & Settings

| # | Feature | Surface | Priority |
|---|---|---|---|
| 3.1 | Branch CRUD (store or warehouse type, address, phone, opening hours) | Admin | P0 |
| 3.2 | Sales channels (`pos_<branch>`, `web_store`, `mobile_app`) | System | P0 |
| 3.3 | Business settings: name, logo, timezone, invoice prefix | Admin | P0 |
| 3.3a | Currency read from `.env` (`APP_CURRENCY`, `APP_CURRENCY_SYMBOL`, `APP_CURRENCY_DECIMALS`) via config; never hard-coded. One `money()` formatter used everywhere | System | P0 |
| 3.4 | Tax settings: VAT/GST rates, inclusive or exclusive | Admin | P0 |
| 3.5 | Receipt / invoice template settings (header, footer, return policy text) | Admin | P1 |
| 3.6 | Which branch fulfils online orders (default branch or nearest branch) | Admin | P1 |
| 3.7 | Notification settings (which events send email/SMS) | Admin | P1 |

## 4. Catalog

| # | Feature | Surface | Priority |
|---|---|---|---|
| 4.1 | Categories (nested), with image & slug | Admin | P0 |
| 4.2 | Brands | Admin | P0 |
| 4.3 | Product CRUD: name, slug, description, category, brand, status (`active` / `draft` / `pos_only` / `online_only`) | Admin | P0 |
| 4.4 | Variants: size, colour, etc., each with its own SKU, barcode, price, weight | Admin | P0 |
| 4.5 | Attribute manager (define Size, Colour, … and their values) | Admin | P0 |
| 4.6 | Product & variant images (multiple, reorderable, WebP conversions) | Admin | P0 |
| 4.7 | Prices stored as integers: cost, regular, sale, optional POS / online price | Admin | P0 |
| 4.8 | Scheduled sale price (start & end date) | Admin | P1 |
| 4.9 | Tax class per product | Admin | P0 |
| 4.10 | Auto-generate barcodes for items without one + print barcode labels | Admin | P1 |
| 4.11 | Bulk import / export products (CSV / Excel) | Admin | P1 |
| 4.12 | Bulk price update | Admin | P1 |
| 4.13 | SEO fields (meta title, description) for the storefront | Admin | P1 |
| 4.14 | Related / cross-sell products | Admin, API | P2 |
| 4.15 | Product tags & collections (e.g. "New Arrivals", "Eid Sale") | Admin, API | P1 |
| 4.16 | Product price-change history | Admin | P1 |

## 5. Inventory

| # | Feature | Surface | Priority |
|---|---|---|---|
| 5.1 | Stock per variant per branch (`on_hand`, `reserved`, `available`) | System | P0 |
| 5.2 | Immutable inventory ledger (every +/− with reason, user, before/after) | System | P0 |
| 5.3 | Concurrency-safe stock deduction (row locks) | System | P0 |
| 5.4 | Online checkout stock reservation with auto-expiry (10–15 min) | System | P0 |
| 5.5 | Stock adjustment (damaged, expired, lost, found) with mandatory reason | Admin | P0 |
| 5.6 | Stock receiving (restock / purchase receipt) | Admin | P0 |
| 5.7 | Stock transfer between branches (`requested → in_transit → received`) | Admin, POS | P1 |
| 5.8 | Stock count / stocktake: count the shelf and the system posts the difference | Admin | P1 |
| 5.9 | Low-stock threshold per variant per branch + alerts | Admin, System | P1 |
| 5.10 | Stock movement history view per product | Admin | P0 |
| 5.11 | Suppliers & purchase orders | Admin | P2 |
| 5.12 | Batch / expiry date tracking (for perishable goods) | Admin | P2 |

## 6. Customers & Loyalty

| # | Feature | Surface | Priority |
|---|---|---|---|
| 6.1 | One customer record shared by POS and online, with phone as the unique key. An online signup and a POS walk-in with the same phone are the same customer | System | P0 |
| 6.1a | Customer created at the POS can later "claim" their account online (set a password / verify the phone by OTP) | API | P1 |
| 6.2 | Default "Walk-in Customer" for anonymous POS sales | POS | P0 |
| 6.3 | Quick-create customer at POS by phone number | POS | P0 |
| 6.4 | Customer list, profile, order history, lifetime spend | Admin | P0 |
| 6.5 | Multiple saved addresses | API | P0 |
| 6.6 | Wishlist | API | P1 |
| 6.7 | Loyalty points: earn per purchase, redeem at POS & online | POS, API | P1 |
| 6.8 | Store credit / wallet (from refunds, usable on any channel) | POS, API | P1 |
| 6.9 | Customer groups (e.g. VIP, wholesale) with group pricing | Admin | P2 |

## 7. Cart & Checkout (Online)

| # | Feature | Surface | Priority |
|---|---|---|---|
| 7.1 | Guest cart via `cart_token` | API | P0 |
| 7.2 | Merge guest cart into customer cart on login | API | P0 |
| 7.3 | Add / update / remove items, with live stock validation | API | P0 |
| 7.4 | Shipping zones & delivery charges (e.g. inside / outside Dhaka) | Admin, API | P0 |
| 7.5 | Choose delivery or store pickup (select branch) | API | P0 |
| 7.6 | Apply coupon code | API | P0 |
| 7.7 | Order summary with tax, discount, shipping breakdown | API | P0 |
| 7.8 | Cash on Delivery | API | P0 |
| 7.9 | Online payment (SSLCommerz / bKash / Stripe) | API | P0 |
| 7.10 | Idempotent order placement (no double orders on retry) | API | P0 |
| 7.11 | Abandoned cart reminders | System | P2 |

## 8. POS Terminal

| # | Feature | Surface | Priority |
|---|---|---|---|
| 8.0 | POS built as Blade pages + AJAX JSON endpoints (cart, scan, pay, hold) | POS | P0 |
| 8.1 | Open shift with opening cash float (required before selling) | POS | P0 |
| 8.2 | Barcode scanner input: a scan adds the item to the cart | POS | P0 |
| 8.3 | Instant product search by name / SKU, with a category grid | POS | P0 |
| 8.4 | Edit quantity, remove line, clear cart | POS | P0 |
| 8.5 | Hold / park a cart and resume it later | POS | P0 |
| 8.6 | Manual discount per line or per order (%, flat), capped by role | POS | P0 |
| 8.7 | Split payment: cash + card + bKash / Nagad on one order | POS | P0 |
| 8.8 | Cash tendered & change calculation | POS | P0 |
| 8.9 | Thermal receipt print (58mm / 80mm) with invoice barcode / QR | POS | P0 |
| 8.10 | Reprint receipt / email or SMS receipt | POS | P1 |
| 8.11 | Cash in / cash out (petty cash) during a shift with notes | POS | P1 |
| 8.12 | Close shift: count cash, show expected vs actual, log the difference (Z-report) | POS | P0 |
| 8.13 | X-report (mid-shift summary without closing) | POS | P1 |
| 8.14 | Keyboard shortcuts for speed (F-keys for pay, hold, search) | POS | P1 |
| 8.15 | Apply loyalty points / store credit / coupon at the counter | POS | P1 |
| 8.16 | Online Orders tab: new-order alerts for the branch, pack, ready-for-pickup, hand over | POS | P1 |
| 8.17 | Cashier's own sales summary for today | POS | P1 |
| 8.18 | Cash drawer kick on payment | POS | P2 |
| 8.19 | Offline mode (queue sales locally, sync when back online) | POS | P2 |

## 9. Orders

| # | Feature | Surface | Priority |
|---|---|---|---|
| 9.1 | One `orders` table for all channels (`channel`, `branch_id`, `placed_by`) | System | P0 |
| 9.2 | Order item snapshots (name, SKU, cost, price, discount, tax) | System | P0 |
| 9.3 | Order status flow: `pending → confirmed → processing → ready_for_pickup / shipped → delivered → completed / cancelled` | System | P0 |
| 9.4 | Payment status: `unpaid → partial → paid → refunded` | System | P0 |
| 9.5 | Order list with filters (status, channel, branch, date, customer) | Admin | P0 |
| 9.6 | Order detail: timeline, payments, items, notes | Admin | P0 |
| 9.7 | Confirm / cancel order (cancel releases reserved stock) | Admin | P0 |
| 9.8 | Assign an online order to a branch for fulfilment | Admin | P1 |
| 9.9 | Internal order notes (staff only, never in API) | Admin | P1 |
| 9.10 | Courier integration & tracking number (Pathao / Steadfast / RedX) | Admin | P2 |
| 9.11 | Printable A4 invoice / packing slip (PDF) | Admin | P1 |
| 9.12 | Customer: my orders, order detail, track status, cancel while pending | API | P0 |
| 9.13 | Sequential, human-readable invoice numbers per branch | System | P0 |

## 10. Payments

| # | Feature | Surface | Priority |
|---|---|---|---|
| 10.1 | `payments` table: many payments per order (method, amount, reference, status) | System | P0 |
| 10.2 | Payment methods: Cash, Card, bKash, Nagad, COD, Gateway, Store Credit | System | P0 |
| 10.3 | Gateway integration (SSLCommerz / bKash) with redirect & callback | API | P0 |
| 10.4 | Webhook handlers with signature verification + idempotency keys | System | P0 |
| 10.5 | Record COD collection when the rider delivers | Admin | P1 |
| 10.6 | Payment reconciliation view (gateway vs system) | Admin | P2 |

## 11. Returns, Refunds & Exchanges

| # | Feature | Surface | Priority |
|---|---|---|---|
| 11.1 | Scan the invoice barcode at the POS to find the original order (any channel) | POS | P1 |
| 11.2 | Return selected items/quantities, with a reason | POS, Admin | P1 |
| 11.3 | Restock the returned item to the branch where it was returned (or mark it damaged) | System | P1 |
| 11.4 | Refund by cash, original method, or store credit | POS, Admin | P1 |
| 11.5 | Exchange: return + new sale in one transaction, settle the difference | POS | P1 |
| 11.6 | Refund approval by manager above a set limit | POS, Admin | P1 |
| 11.7 | Customer requests a return online (RMA request) | API | P2 |
| 11.8 | Return window / policy rules (e.g. 7 days) | Admin | P1 |

## 12. Promotions

| # | Feature | Surface | Priority |
|---|---|---|---|
| 12.1 | Coupon codes: % or flat, minimum spend, expiry, usage limits | Admin, API, POS | P0 |
| 12.2 | Coupons restricted to a channel / branch / category / product | Admin | P1 |
| 12.3 | Automatic promotions (e.g. 10% off a category, no code needed) | Admin | P1 |
| 12.4 | Buy X get Y / bundle deals | Admin | P2 |
| 12.5 | Free shipping rules | Admin | P1 |
| 12.6 | Promotion usage report | Admin | P1 |

## 13. Storefront API (`/api/v1`)

| # | Feature | Surface | Priority |
|---|---|---|---|
| 13.1 | Versioned routes under `/api/v1` | API | P0 |
| 13.2 | API Resources for every response; never expose cost, internal notes, agent IDs | API | P0 |
| 13.3 | Product listing with filters (category, brand, price, attributes), sorting, pagination | API | P0 |
| 13.4 | Product detail with variants, images, available stock flag | API | P0 |
| 13.5 | Search (name, SKU, tag) | API | P0 |
| 13.6 | Categories, brands, collections, banners endpoints | API | P0 |
| 13.7 | Store / branch list (for pickup) | API | P1 |
| 13.8 | Consistent error format & validation messages | API | P0 |
| 13.9 | Rate limiting (public vs authenticated) | API | P0 |
| 13.10 | Auto-generated API documentation (Scramble) | API | P0 |
| 13.11 | CORS config for allowed frontend domains | API | P0 |
| 13.12 | Product reviews & ratings | API, Admin | P2 |
| 13.13 | Storefront content: homepage banners, CMS pages (About, Policy) | Admin, API | P1 |

## 14. Reports & Dashboard

| # | Feature | Surface | Priority |
|---|---|---|---|
| 14.1 | Dashboard: today's sales, orders, top products, low stock, by channel | Admin | P0 |
| 14.2 | Sales report (date, branch, channel, cashier filters) | Admin | P0 |
| 14.3 | Gross profit report (revenue − cost) | Admin | P1 |
| 14.4 | Tax collected report | Admin | P1 |
| 14.5 | Shift / Z-report history with cash discrepancies | Admin | P0 |
| 14.6 | Cashier performance (sales, discounts given, refunds, voids) | Admin | P1 |
| 14.7 | Inventory valuation (stock × cost per branch) | Admin | P1 |
| 14.8 | Stock movement report | Admin | P1 |
| 14.9 | Best / worst sellers, dead stock | Admin | P1 |
| 14.10 | Payment method breakdown | Admin | P1 |
| 14.11 | Export any report to CSV / Excel / PDF | Admin | P1 |
| 14.12 | Customer report (new vs returning, top customers) | Admin | P2 |

## 15. Notifications

| # | Feature | Surface | Priority |
|---|---|---|---|
| 15.1 | Order confirmation email / SMS to customer | System | P0 |
| 15.2 | Order status change notifications (shipped, ready for pickup, delivered) | System | P1 |
| 15.3 | New online order alert to the assigned branch (POS + admin) | System | P1 |
| 15.4 | Low-stock alert to managers | System | P1 |
| 15.5 | OTP / password reset SMS | System | P1 |
| 15.6 | In-app notification bell in the admin panel | Admin | P1 |
| 15.7 | Push notifications to the mobile app | System | P2 |

## 16. Security, Audit & Operations

| # | Feature | Surface | Priority |
|---|---|---|---|
| 16.1 | Separate guards: staff (session) vs customer (token), with no cross-access | System | P0 |
| 16.2 | Activity audit log: price changes, discounts, cancellations, refunds, shift closures, role changes | Admin | P0 |
| 16.3 | Audit log viewer with filters | Admin | P1 |
| 16.4 | Queues (Redis + Horizon) for emails, SMS, PDFs, alerts | System | P1 |
| 16.5 | Scheduled jobs: release expired reservations, scheduled prices, daily reports | System | P0 |
| 16.6 | Automated database backups | System | P0 |
| 16.7 | Error monitoring & logging | System | P1 |
| 16.8 | Feature & unit tests for services (stock, orders, payments) | System | P0 |
| 16.9 | Soft deletes for products, customers, staff (never hard-delete history) | System | P0 |
| 16.10 | Health-check endpoint | System | P2 |

---

## MVP Summary (all P0)

A launch is possible when:
- Staff can log in by role, and customers can register and log in through the API.
- Products with variants, barcodes, prices and images can be managed.
- Stock is tracked per branch with a ledger, and overselling is impossible.
- A cashier can open a shift, scan, sell, take split payments, print a receipt, and close the shift with a Z-report.
- An online customer can browse, add to cart, use a coupon, check out (COD or gateway), and track the order.
- Admins see all orders in one place, and the dashboard plus sales and shift reports work.
- Sensitive actions are audit-logged, and the API is versioned, documented and rate-limited.

> **Decisions made** (see goal.md → Key Decisions): single business with retail store(s) · one shared customer record · single currency, read from `.env` · POS as Blade + AJAX.
> **Still open:** offline POS (kept at P2).
