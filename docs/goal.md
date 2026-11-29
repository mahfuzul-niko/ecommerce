# Project Goal — Omnichannel Commerce Platform (Admin + POS + Storefront API)

## 1. Vision

Build a single **Laravel monolith** that runs a business across every sales channel from one source of truth:

- **Admin Panel** (Blade/Livewire, using the `docs/backendtheme/` design language) for owners and managers.
- **POS Terminal** inside the same backend for in-store cashiers.
- **Versioned REST API** (`/api/v1/...`) for external storefronts (Web, Next.js, Flutter/mobile apps).

POS sales and online orders share **one catalog, one inventory ledger, and one order system**. Permissions are isolated by guard and role. Business logic is unified in a shared service layer.

## 2. Key Decisions

| Decision | Choice |
|---|---|
| **Business model** | Single business with physical retail store(s). Not multi-tenant. |
| **Customers** | **One shared customer record** for POS and online, matched by phone number. A customer can order from home or walk into the store, and keeps one history, one loyalty balance, and one store credit. |
| **Currency** | Single currency for now (BDT). It's **never hard-coded**: always read it from config backed by `.env` (`APP_CURRENCY`, `APP_CURRENCY_SYMBOL`, `APP_CURRENCY_DECIMALS`). |
| **POS UI** | Blade pages in the `docs/backendtheme/` design, made interactive with **AJAX** calls to JSON endpoints. May be revisited once the theme is integrated. |
| **Offline POS** | Not decided yet. Treated as P2 for now. |

## 3. Core Principles

| Principle | Meaning |
|---|---|
| **One source of truth** | Products, stock, orders, and payments live in shared tables, separated by `channel` and `branch_id`. |
| **Thin controllers, shared services** | `app/Services/` (`OrderService`, `CartService`, `StockService`, …) is called by both Web/POS and API controllers. |
| **Integer money** | All monetary values are stored in the smallest currency unit (paisa/cents). No floats. |
| **Immutable history** | Order items snapshot name/SKU/price/cost/tax, and the inventory ledger is append-only. |
| **Concurrency-safe stock** | Row locks (`lockForUpdate()`) and reservations stop overselling between POS and online. |
| **Least privilege** | Staff and customers use separate guards. Every staff action is gated by RBAC and audit-logged. |
| **Strict API contracts** | API Resources expose only public fields: never `cost_price`, internal notes, or agent IDs. |

## 4. Actors & Roles

| Actor / Account Type | Role / Persona | Access & Responsibilities | Auth Guard |
|---|---|---|---|
| **Staff (`type: admin`)** | **Super Admin** (Spatie role) | Everything: settings, finance reports, staff management, store management | `web` (session) |
| **Staff (`type: admin`)** | **Store Manager** (Spatie role) | Products, stock adjustments, refunds approval, store-level reports | `web` (session) |
| **Staff (`type: admin`)** | **Cashier** (Spatie role) | POS screen, customer lookup, walk-in orders, shifts, fulfilling assigned online orders | `web` (session) |
| **Customer (`type: user`)** | **Customer** | One shared record. Online: browse, cart, checkout, orders, returns via API. In store: identified by phone at the POS for history, loyalty and credit | `sanctum` (token) online; no login at the POS |
| **Guest Shopper** | **Guest** | Browse and guest cart (`cart_token`), merged on login | none / cart token |

> [!NOTE]
> `type` on the `users` table (`admin` vs `user`) acts as the top-level account portal classifier. Inside `type: admin`, Spatie Laravel Permission provides granular RBAC (`Super Admin`, `Store Manager`, `Cashier`) with specific permissions (`products.edit`, `refunds.approve`, `pos.access`, etc.).

## 5. Roadmap & Deliverables

### Phase 1 — Multi-Guard Auth, Roles & Channel Foundation
- [x] Session-based staff authentication with multi-identifier login (email / username / phone)
- [x] User account `type` (`admin` vs `user`) with `UserTypeMiddleware` (`type:admin`)
- [ ] `customers` table shared by POS and online (unique phone), with a Sanctum token guard for API login
- [ ] Currency config (`config/shop.php`) read from `.env`, plus a money formatting helper
- [ ] Granular RBAC (Spatie Laravel Permission) for staff (`type: admin`): Super Admin, Store Manager, Cashier
- [ ] `branches` table: outlets and warehouses
- [ ] `channels` table: `pos_<branch>`, `web_store`, `mobile_app`
- [ ] Service layer skeleton in `app/Services/`

### Phase 2 — Unified Catalog, Barcodes & Pricing
- [ ] `products` (name, slug, description, brand, category, status: `active` / `draft` / `pos_only` / `online_only`)
- [ ] `product_variants` (unique `sku`, `barcode` EAN-13/UPC/Code128, attributes, weight, images)
- [ ] Integer pricing: `cost_price`, `regular_price`, `sale_price`, optional `pos_price` / `online_price`
- [ ] Tax classes (inclusive/exclusive) per product or branch
- [ ] Media library with WebP conversions
- [ ] Printable barcode label generation

### Phase 3 — Multi-Location Inventory & Ledger
- [ ] `branch_stocks` (`quantity_on_hand`, `reserved_quantity` per variant + branch)
- [ ] Checkout reservations (10–15 min hold) and atomic POS deduction
- [ ] Stock transfers (`in_transit` → `received`) between warehouse and branches
- [ ] Adjustments for damaged/expired/lost items with mandatory reasons
- [ ] Immutable `inventory_ledgers` (type, user, before/after balance)

### Phase 4 — Dual-Mode Cart & Checkout Engine
- [ ] API cart with guest `cart_token` → merges into customer on login
- [ ] Shipping zones, delivery charges, online tax
- [ ] POS hold/park carts and quick walk-in / phone-based customer creation
- [ ] Agent manual discounts capped by role permission
- [ ] Unified promotion engine: coupons, auto promos, loyalty points (POS + API)

### Phase 5 — POS Terminal Module
- [ ] Shift management (`pos_shifts`): opening float, cash-in/out, Z-report with discrepancy logging
- [ ] Barcode-scanner input and instant SKU/name search
- [ ] Split payments (Cash, Card, bKash/Mobile Banking)
- [ ] Thermal receipt (58mm/80mm) with invoice QR/barcode
- [ ] "Store Pickup / Online Orders" tab: alerts, pack, hand over to rider or customer

### Phase 6 — Unified Orders, Payments & Returns
- [ ] Shared `orders` / `order_items` with immutable snapshots, `channel`, `branch_id`
- [ ] Order state machine: `pending → confirmed → processing → ready_for_pickup/shipped → delivered → completed/cancelled` (POS walk-in → `completed`)
- [ ] Payment state machine: `unpaid → partial → paid → refunded`
- [ ] `payments` table (one-to-many) and gateway webhooks with idempotency keys (Stripe, SSLCommerz, bKash)
- [ ] Omnichannel RMA: return/exchange online orders at any branch POS, restock locally, refund as cash or store credit

### Phase 7 — Storefront API, Reporting & Hardening
- [ ] `/api/v1` with API Resources (`ProductResource`, `OrderResource`, …)
- [ ] Auto-generated API docs (Scramble or L5-Swagger)
- [ ] Reports filterable by date, branch, channel, agent: sales, gross profit, tax, discounts, low stock
- [ ] Queues (Redis + Horizon) for emails/SMS, PDF invoices, and stock alerts
- [ ] Separate rate limits for public API and internal POS routes
- [ ] Activity audit log (`spatie/laravel-activitylog`) for price changes, cancellations, discounts, shift closures

## 6. Definition of Success

The project goal is met when:

1. A walk-in POS sale and an online API checkout for the **same last unit** can never both succeed.
2. Every stock movement can be traced in the ledger to a user or process, with before/after balances.
3. Past invoices stay correct after any later price, tax, or product edit.
4. A cashier sees only the POS and their assigned orders. A customer token can never reach staff routes.
5. An order placed online can be returned at any physical branch.
6. Owners can see revenue, profit, tax, and agent performance per branch and per channel.
7. The public API is versioned, documented, rate-limited, and leaks no internal fields.

## 7. Tech Stack

- **Backend:** Laravel 13, PHP 8.3+
- **Admin UI:** Blade, styled per `docs/backendtheme/`
- **POS UI:** Blade + AJAX (JSON endpoints), styled per `docs/backendtheme/`
- **API Auth:** Laravel Sanctum
- **RBAC:** spatie/laravel-permission
- **Media:** spatie/laravel-medialibrary (S3/R2-ready)
- **Audit:** spatie/laravel-activitylog
- **Queues:** Redis + Laravel Horizon
- **API Docs:** Scramble / L5-Swagger
- **Testing:** Pest 4
