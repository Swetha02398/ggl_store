# Golden Green Leaf (GGL™) – Comprehensive QA Testing Flow & Test Cases

This document outlines the complete architectural user flows, end-to-end testing scenarios, and test cases for **Golden Green Leaf (GGL™) E-Commerce Platform**, operated by **Sree Karkuvel Agencies**.

---

## 🔑 1. Test Environments & Default Credentials

| Portal | URL | Default Username / Email | Password | Role / Access |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin Portal** | `http://localhost:8000/admin/login` | `admin@gglproducts.com` | `Admin@GGL2026` | Full Admin Privileges |
| **Customer Storefront** | `http://localhost:8000/login` | `customer@example.com` | `Customer@123` | Registered Buyer Account |
| **New Customer Registration** | `http://localhost:8000/register` | *(Dynamic Form)* | *(User chosen)* | Storefront Customer |

---

## 🛍️ 2. Flow 1: Customer Storefront Flow (Buyer Journey)

```
[ Homepage / Sliders ]
       │
       ▼
[ Search / Category Filters ]
       │
       ▼
[ Product Detail Page (PDP) ] ──► [ Variant Selection (100g, 250g, 500g) ]
       │                                     │
       ▼                                     ▼
[ Add to Wishlist ]                   [ Add to Cart ]
                                             │
                                             ▼
                                      [ Cart Drawer / Page ]
                                             │
                                             ▼
                                   [ Apply Coupon Code ]
                                             │
                                             ▼
                                  [ Checkout & Address ]
                                             │
                                             ▼
                                [ Razorpay Payment Gateway ]
                                  ├── Success ──► [ Thank You & Order Stepper ]
                                  └── Failed  ──► [ Retry Payment Screen ]
```

### 2.1. Homepage & Navigation
- **Hero Banners**:
  - Auto-scrolling and manual navigation indicators.
  - Clicking banner CTA redirects to the mapped product or category URL.
- **Theme Switcher**:
  - Toggle between Luxury Dark Mode and Light Mode.
  - Verify mode is saved in browser `localStorage` and persists across page reloads.
- **Header & Mobile Drawer**:
  - Logo redirects to `/`.
  - Category navigation dropdowns.
  - Search icon / bar, Wishlist counter, and Cart drawer trigger with live item count.
- **Promo Video Ad Section**:
  - HTML5 video playback, mute/unmute, and poster image display.

### 2.2. Product Discovery & Faceted Search
- **Live Search (`/search`, `/search/suggestions`)**:
  - Type 2+ characters to trigger real-time AJAX suggestions.
  - Pressing Enter redirects to `/search?q=query` with pagination and faceted filters.
- **Category Browsing (`/categories`, `/category/{slug}`)**:
  - Filtering by price range, availability, and weight variants.
  - Sorting options: Price (Low to High / High to Low), Newest Arrivals, Bestsellers.
- **Special Offers Page (`/offers`)**:
  - Displays all items with active discounted offers and badges.

### 2.3. Product Detail Page (PDP - `/product/{slug}`)
- **Image Gallery & Zoom**:
  - Primary image display with thumbnail navigation and zoom functionality.
- **Variant Selector**:
  - Switching size/weight (e.g., `100 g`, `250 g`, `500 g`, `1 L`) must dynamically update:
    - Current MRP (₹)
    - Variant SKU
    - Real-time stock status (In Stock vs. Out of Stock).
- **Quantity Selector**:
  - Increments and decrements with min = 1 and max = available variant stock.
- **Cart & Wishlist Actions**:
  - "Add to Cart" opens the slide-over Cart Drawer.
  - "Buy Now" adds the variant to cart and immediately redirects to `/checkout`.
  - Heart icon toggles product in customer's Wishlist (`/wishlist`).

### 2.4. Cart & Discount Coupons (`/cart`)
- **Cart Drawer & Page**:
  - Live quantity adjustment (+ / -) recalculates item subtotal, cart total MRP, and tax.
  - Item removal with confirmation.
- **Coupon Application**:
  - Valid coupon: Displays green success alert and subtracts discount amount from order total.
  - Invalid / Expired coupon: Displays appropriate error feedback.
  - Minimum order amount check: Rejects coupon if cart value does not satisfy coupon rules.
  - "Remove Coupon" button restores original pricing.

### 2.5. Checkout & Shipping (`/checkout`)
- **User Authentication**:
  - Support for logged-in customers (auto-fills profile & default address).
  - Guest checkout option.
- **Shipping Address Form**:
  - Full Name, Phone (10 digits validation), Email address.
  - Street Address, Landmark, City, State dropdown, Pincode (6 digits validation).
- **Shipping Rates Calculation**:
  - Delivery charge automatically applied or set to Free based on order total threshold.

### 2.6. Payment Processing (Razorpay Test Gateway)
- **Modal Trigger**:
  - Clicking "Proceed to Payment" invokes the official Razorpay test checkout window.
- **Scenario A (Payment Success)**:
  - Select Test Card / UPI / Netbanking and click `Success`.
  - Razorpay returns `razorpay_payment_id`, `razorpay_order_id`, and `razorpay_signature`.
  - Backend verifies HMAC SHA256 signature.
  - Cart is cleared, inventory stock is decremented in DB.
  - Customer is redirected to `/checkout/thank-you/{orderNumber}`.
- **Scenario B (Payment Failed / Cancelled)**:
  - Close payment popup or simulate `Failure`.
  - Order is marked with status `payment_failed` / `pending`.
  - Customer is redirected to `/checkout/failed/{orderNumber}` with a "Retry Payment" button.

### 2.7. Customer Account & Order Tracking (`/account`)
- **Order History (`/account/orders`)**:
  - Table of past and active orders with dates, total amounts, and statuses.
- **Order Details & Live Stepper (`/account/orders/{orderNumber}`)**:
  - Visual 5-step progress bar: `Pending` ➔ `Confirmed` ➔ `Processing` ➔ `Shipped` ➔ `Delivered`.
  - Courier Name and AWB Tracking Number display with direct tracking link.
- **Profile & Security (`/account/profile`)**:
  - Update personal information, phone number, and delivery address.
  - Change password and Forgot Password OTP verification flow.

---

## ⚙️ 3. Flow 2: Admin Panel Management Flow (Store Operations)

```
[ Admin Login (/admin/login) ]
              │
              ▼
    [ Dashboard Metrics ]
    ├── Total Revenue & Orders
    ├── 7-Day Sales Chart
    └── Low Stock Alerts
              │
  ┌───────────┼───────────┬─────────────┬─────────────┐
  ▼           ▼           ▼             ▼             ▼
[Catalog]  [Stock]     [Orders]     [Marketing]   [Settings]
- Category - Inline Qty- List Orders- Coupons     - Shipping
- Products - Threshold - Status Upd - Offers      - Brand/GST
- Variants - Alerts    - AWB Track  - Banners     - SMS/Mail
                       - Print Slip - Video Ads
```

### 3.1. Authentication & Security
- Guarded URL: `/admin/login` (Unauthorized users redirected to login).
- Forgot Password with OTP sent to verified administrative email.
- Logout functionality with session termination.

### 3.2. Dashboard Overview (`/admin/dashboard`)
- **Key Metric KPI Cards**:
  - Total Revenue (₹)
  - Total Orders Count
  - Pending Orders Count
  - Total Registered Customers
  - Low Stock Warning Count
  - Total Catalog Products Count
- **7-Day Interactive Sales Chart**: Graph displaying order count and revenue over the last week.

### 3.3. Catalog Management
- **Categories (`/admin/categories`)**:
  - Create, view, edit, and delete categories.
  - Image upload for category banners.
  - Status toggle (Active / Inactive).
- **Products & Variants (`/admin/products`)**:
  - Add new product with Name, Category, HSN Code, Ingredients, and Shelf Life.
  - Create multiple size variants per product (Weight, SKU, MRP, Stock).
  - Multiple image upload, Set as Primary Image, and Image Delete.
  - Active / Inactive product toggle.

### 3.4. Inventory & Stock Controls (`/admin/stock`)
- **Inline Stock Editing**:
  - Change variant stock numbers directly in table cells and click Save (No page refresh needed).
- **Low Stock Threshold Settings**:
  - Set individual variant alert limits (e.g., notify when stock falls below 10 units).

### 3.5. Order Management & Fulfillment (`/admin/orders`)
- **Order Filtering & Search**:
  - Filter by order status: `Pending`, `Confirmed`, `Processing`, `Shipped`, `Delivered`, `Cancelled`.
  - Search by Order Number, Customer Name, or Date Range.
- **Status Updates**:
  - Advance orders through fulfillment stages.
- **Courier AWB Tracking Integration**:
  - Input Courier Name (e.g., ST Courier, DTDC, Professional Courier) and AWB Tracking ID.
  - Saves tracking history and updates customer-facing status.
- **Invoice & Packing Slip Generator (`/admin/orders/{id}/print`)**:
  - Generates printer-friendly packing slips containing brand header, customer address, HSN codes, and itemized totals.

### 3.6. Marketing & Promotions
- **Coupons (`/admin/coupons`)**:
  - Code generation (e.g., `GGLFIRST`, `FESTIVE10`).
  - Discount type: Percentage (%) or Flat Amount (₹).
  - Minimum cart purchase requirement and expiration date bounds.
- **Offers & Discounts (`/admin/offers`)**:
  - Special discount campaigns mapped directly to categories or specific products.
- **Banners & Video Ads (`/admin/banners`, `/admin/video-ads`, `/admin/promo-sections`)**:
  - Manage hero homepage slider slides (Desktop & Mobile viewports).
  - Video upload / URL configuration for the home promotional section.

### 3.7. Store Settings & Communications (`/admin/settings`, `/admin/shipping`)
- **Shipping Configuration**:
  - Set base shipping flat fee and free-shipping minimum order cart threshold.
- **Business Details**:
  - Manage brand logos (Dark/Light), phone numbers, GSTIN, and FSSAI license numbers.
- **Test Triggers**:
  - "Send Test SMS" and "Send Test Email" buttons to verify delivery gateway health.
- **Enquiries Inbox (`/admin/enquiries`)**:
  - View, mark as read, and delete submissions from the storefront "Contact Us" form.

---

## 🧪 4. QA Functional Test Cases Matrix

| Test ID | Module | Test Scenario | Steps to Execute | Expected Result | Priority |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-001** | Theme | Dark / Light Mode Switch | Click theme toggle icon on header and reload page | Theme persists in selected mode without resetting | P2 |
| **TC-002** | Search | Live Ajax Suggestion | Type "tea" in search input | Dropdown displays matching products with image & price | P1 |
| **TC-003** | PDP | Variant Switching | Click between 100g, 250g, and 500g buttons | MRP price, SKU, and Stock status update immediately | P0 |
| **TC-004** | Inventory | Out of Stock Handling | Set variant stock to 0 in admin, refresh product page | "Out of Stock" badge displayed; "Add to Cart" button disabled | P0 |
| **TC-005** | Cart | Quantity Stock Boundary | Attempt to increase cart item qty beyond available stock | System restricts increment and displays limit alert | P0 |
| **TC-006** | Coupon | Minimum Cart Value Validation | Apply coupon requiring ₹500 on a ₹300 cart | Error message: "Minimum cart value of ₹500 required" | P1 |
| **TC-007** | Checkout | Required Form Validations | Leave Name/Phone/Address empty and submit checkout | Form highlights invalid fields and blocks submission | P0 |
| **TC-008** | Payment | Razorpay Modal Dismissal | Open Razorpay modal, close without paying | Order marked pending/failed; user routed to retry screen | P0 |
| **TC-009** | Payment | Payment Signature Verification | Complete test payment on Razorpay modal | Order marked as confirmed; stock decremented; thank-you page displayed | P0 |
| **TC-010** | Admin | Inline Stock Update | Update variant quantity in `/admin/stock` table and click Save | Stock saved to DB without page reload; reflects on storefront | P0 |
| **TC-011** | Admin | Order Tracking Update | Enter Courier Name & AWB in Admin order view | Customer order page displays tracking number & live status | P0 |
| **TC-012** | Admin | Print Invoice Formatting | Click "Print Slip" on an order | Clean print preview with company details, GSTIN, FSSAI, itemized pricing | P1 |
| **TC-013** | Customer | Order Tracking Stepper | View order in customer account | Progress stepper highlights current order state accurately | P1 |
| **TC-014** | Customer | Forgot Password OTP Flow | Request reset on `/forgot-password`, enter received OTP | User allowed to set new password and login successfully | P0 |
| **TC-015** | Security | Rate Limiting on Login | Attempt 6+ incorrect logins within 1 minute | HTTP 429 Too Many Requests throttle response triggered | Security |
