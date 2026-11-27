# Golden Green Leaf (GGL™) – E-Commerce Platform

Production-ready, high-tech, premium E-Commerce web platform with a custom Admin Management Panel for **Golden Green Leaf (GGL™)**, operated by **Sree Karkuvel Agencies** (Pudukkottai, Tamil Nadu). Built on Laravel 12/13 with Tailwind CSS, Alpine.js, and Vite.

---

## 🏢 1. Business & Brand Details

- **Company**: Sree Karkuvel Agencies (Proprietorship, Owner: Subha)
- **Brand**: Golden Green Leaf (short: GGL™)
- **Address**: 63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001
- **Phones**: +91 8089881225 | +91 8189828844
- **Emails**: `sreekarkuvelagencies@gmail.com` | `support@gglproducts.com`
- **GSTIN**: `33FWSPS1961M1ZN`
- **FSSAI Licence**: Registered placeholder (managed via Admin Settings)
- **Trademark**: GGL™ (no ® symbol)
- **Product Ranges**: Tea (CTC, Green, Black, Flavour, Luxury, Aroma, Fruit), Flower Infusions, Coffee (Filter, Flavour), Chocolates, Wood-pressed Oils (Vaagai chekku), Aval / Flakes (Rice, Millets, Pulses, Grains), Seeds, Dry Fruits & Raisins, Forest Honey / Cultured Ghee / Nattusarkarai, Herbal Products.
- **Pricing Policy**: Strict Maximum Retail Price (MRP) Storefront. Wholesale and distributor prices are never exposed to customers.

---

## 🔐 2. Default Seeded Credentials

### Super Administrator
- **Admin Login URL**: `/admin/login`
- **Email**: `admin@gglproducts.com`
- **Password**: `Admin@GGL2026`
- **Role**: `super_admin` (Full administrative privileges)
- **Additional Roles**: `manager` (Store Manager), `staff` (Fulfillment & Support)

### Customer Test Account
- **Storefront Login URL**: `/login`
- **Email**: `customer@example.com`
- **Password**: `Customer@123`

---

## 🎨 3. Design System & Theme Tokens

- **Theme Mode**: Luxury Dark Mode (default) with persistent Light Mode toggle powered by Alpine.js and `localStorage`.
- **Primary Gold Gradient**: `linear-gradient(135deg, #A87818 0%, #D5AE67 45%, #C8A858 70%, #A87818 100%)`
- **Secondary Leaf Gradient**: `linear-gradient(135deg, #3C861E 0%, #639C38 50%, #A4C639 100%)`
- **Surfaces**:
  - Background: `#000000`
  - Elevated Surface: `#0B0B0B`
  - Card Surface: `#141414`
  - Glass Layer: `rgba(255, 255, 255, 0.05)` with `backdrop-blur-md`
- **Borders**: Subdued luxury hairline borders (`rgba(200, 168, 88, 0.25)`)
- **Typography**: Headings: *Cinzel* / *Playfair Display*; Body: *Inter* / *Poppins*

---

## 🚀 4. Setup & Installation Guide

### Prerequisites
- PHP 8.2 or higher (with `pdo_mysql`, `sqlite3`, `gd`, `fileinfo`, `mbstring`, `openssl`, `curl`)
- MySQL 8.0+ or MariaDB 10.4+ (running on XAMPP default port `3306`)
- Node.js 18+ & npm
- Composer 2.x

### Quick Installation Commands

```bash
# 1. Navigate to project root
cd c:\xampp\htdocs\ggl_store

# 2. Environment Configuration
cp .env.example .env

# 3. Install PHP Dependencies
composer install

# 4. Generate Application Encryption Key
php artisan key:generate

# 5. Run Database Migrations & Seeds
# (Creates database schema, roles, super admin, categories, 25+ products, coupons, banners, static pages, and settings)
php artisan migrate:fresh --seed

# 6. Create Public Storage Symlink
php artisan storage:link

# 7. Compile Frontend Bundles
npm.cmd install
npm.cmd run build

# 8. Start Local Development Server
php artisan serve
```

Access the Storefront at `http://localhost:8000` and the Admin Panel at `http://localhost:8000/admin`.

---

## ⚙️ 5. Required `.env` Configuration Keys

```env
APP_NAME="Golden Green Leaf"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_TIMEZONE=Asia/Kolkata
APP_URL=http://localhost:8000

# Database Configuration (MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ggl_store
DB_USERNAME=root
DB_PASSWORD=

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Razorpay Payment Gateway (Test Mode)
RAZORPAY_KEY=rzp_test_placeholder_key
RAZORPAY_SECRET=rzp_test_placeholder_secret
RAZORPAY_WEBHOOK_SECRET=

# SMS Gateway Configuration
SMS_PROVIDER=log
SMS_API_KEY=
SMS_SENDER_ID=GGLIND
SMS_DLT_TE_ORDER_CONFIRM=1007123456789012345
```

---

## 📁 6. Complete Architecture & Folder Tree

The codebase is organized into **Shared**, **Site**, and **Admin** domains:

```
c:\xampp\htdocs\ggl_store\
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── ImportProductsCsv.php     # Custom CSV batch importer
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Shared/
│   │   │   │   ├── BaseController.php
│   │   │   │   ├── PaymentWebhookController.php
│   │   │   │   ├── SeoFeedController.php # Dynamic sitemap.xml & robots.txt
│   │   │   │   └── UploadController.php
│   │   │   ├── Site/
│   │   │   │   ├── AccountController.php # Customer profile & security
│   │   │   │   ├── AuthController.php    # Customer registration, login, reset
│   │   │   │   ├── CartController.php    # Cart drawer & session/DB cart
│   │   │   │   ├── CategoryController.php# Filtered category grids
│   │   │   │   ├── CheckoutController.php# Address & Razorpay checkout
│   │   │   │   ├── ContactController.php # Contact page & enquiry submission
│   │   │   │   ├── HomeController.php    # Dynamic home page with sliders & video
│   │   │   │   ├── OrderController.php   # Customer order tracking & stepper
│   │   │   │   ├── PageController.php    # CMS dynamic pages (About, Terms, etc.)
│   │   │   │   ├── PaymentController.php # Razorpay signature verification & retry
│   │   │   │   ├── ProductController.php # Product PDP with variant picker
│   │   │   │   └── SearchController.php  # Live dropdown search & faceted filtering
│   │   │   └── Admin/
│   │   │       ├── AuthController.php    # Guarded admin login & logout
│   │   │       ├── BannerController.php  # Hero banner slider management
│   │   │       ├── CategoryController.php# Category hierarchy & image upload
│   │   │       ├── CouponController.php  # Coupon codes CRUD & rules
│   │   │       ├── CustomerController.php# Customer directory & order breakdown
│   │   │       ├── DashboardController.php# 6 metric cards & 7-day orders chart
│   │   │       ├── EnquiryController.php # Contact enquiries inbox
│   │   │       ├── OrderController.php   # Order fulfillment & status updates
│   │   │       ├── PageController.php    # Static pages content editor
│   │   │       ├── ProductController.php # Products & variant management
│   │   │       ├── PromoSectionController.php # Showcase toggles & video settings
│   │   │       ├── ReportController.php  # Date-range sales auditing & CSV export
│   │   │       ├── SeoController.php     # Metadata & robots directives
│   │   │       ├── SettingController.php # Brand logos, business details, toggles
│   │   │       ├── StockController.php   # Inline stock editing & low stock alerts
│   │   │       └── TrackingController.php# Courier AWB & packing slip generator
│   │   ├── Middleware/
│   │   │   ├── EnsureAdmin.php           # Admin guard protection
│   │   │   ├── EnsureCustomer.php        # Customer guard protection
│   │   │   └── ShareSettings.php         # Shares active brand assets & settings to all views
│   │   └── Requests/
│   │       ├── Admin/ (Product, Category, Banner, Coupon, Page, Setting requests)
│   │       └── Site/ (Checkout, Enquiry, Auth requests)
│   ├── Models/
│   │   ├── Shared/
│   │   │   ├── Banner.php
│   │   │   ├── Category.php
│   │   │   ├── Coupon.php
│   │   │   ├── Enquiry.php
│   │   │   ├── Order.php
│   │   │   ├── OrderItem.php
│   │   │   ├── OrderStatusHistory.php
│   │   │   ├── Page.php
│   │   │   ├── Payment.php
│   │   │   ├── Product.php
│   │   │   ├── ProductImage.php
│   │   │   ├── ProductVariant.php
│   │   │   ├── PromoSection.php
│   │   │   ├── Setting.php
│   │   │   └── User.php
│   │   ├── Site/
│   │   │   ├── Cart.php
│   │   │   └── CartItem.php
│   │   └── Admin/
│   │       ├── Admin.php
│   │       └── Role.php
│   └── Services/
│       ├── Shared/
│       │   ├── Contracts/SmsProviderInterface.php
│       │   ├── Drivers/LogSmsDriver.php
│       │   ├── SmsService.php
│       │   └── StockService.php
│       └── Site/
│           └── PaymentService.php
├── config/
│   ├── auth.php                          # Guards: web (User) and admin (Admin)
│   └── brand.php                         # Brand defaults & logo fallbacks
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_11_26_000001_create_roles_and_admins_tables.php
│   │   ├── 2026_11_26_000002_create_catalog_tables.php
│   │   ├── 2026_11_26_000003_create_cart_checkout_tables.php
│   │   └── 2026_11_26_000004_create_content_and_seo_tables.php
│   └── seeders/
│       ├── AdminSeeder.php
│       ├── CategorySeeder.php
│       ├── ProductSeeder.php
│       ├── CouponSeeder.php
│       ├── ContentSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   └── images/
│       └── brand/
│           ├── ggl-logo-dark.jpeg
│           ├── ggl-logo-light.jpeg
│           ├── favicon.png
│           └── apple-touch-icon.png
├── resources/
│   ├── css/ (global.css, site.css, admin.css)
│   ├── js/ (global.js, site.js, admin.js)
│   └── views/
│       ├── admin/ (banners, categories, coupons, customers, dashboard, enquiries, orders, pages, products, promo-sections, reports, seo, settings, stock)
│       ├── global/ (components, errors 404/500, layouts/base, partials/seo, loading-screen)
│       └── site/ (account, auth, cart, checkout, home, orders, pages, products)
└── routes/
    ├── admin.php                         # Admin control routes (prefix: admin)
    ├── global.php                        # Dynamic sitemaps, robots, shared webhooks
    ├── site.php                          # Storefront catalog, cart, checkout, CMS
    └── web.php                           # Modular route orchestrator
```

---

## 🛠️ 7. Artisan Commands Reference

### Batch CSV Product Importer
Easily import high-volume products, variants, and stock from a CSV file:

```bash
php artisan products:import path/to/products.csv
```

**Required CSV Columns**:
`category, name, size_label, hsn, mrp, stock, description`

### Automated Test Suite
Run the comprehensive test suite covering all 4 phases:

```bash
# Run all tests across the system
php artisan test

# Run individual phase tests
php artisan test --filter=Phase1Test
php artisan test --filter=Phase2Test
php artisan test --filter=Phase3Test
php artisan test --filter=Phase4Test
```

---

## 📖 8. Administrator User Guide

### A. Catalog & Variant Management
1. **Navigate to `Catalog > Products`**: View all catalog entries with search and stock counters.
2. **Add / Edit Product**:
   - Provide product name, category, HSN code, ingredients, shelf life, and SEO meta tags.
   - Configure multiple size variants (e.g., `100 g`, `250 g`, `500 ml`, `1 L`).
   - Each variant holds its own unique SKU, **MRP (in ₹)**, and live warehouse inventory.
   - Upload high-resolution product photos with custom alt text. Mark one variant as default.

### B. Inline Stock Management & Threshold Alerts
1. **Navigate to `Inventory > Stock Management`**:
   - Every product variant displays an editable stock field.
   - Enter new quantity values and click **Save** to update instantly without reloading the page.
2. **Low Stock Alerts**:
   - Variants falling below the configured threshold (default: 5 units) are highlighted with a red badge.
   - Filter directly by "Low / Zero Stock" to plan procurement batches.

### C. Order Processing, AWB Tracking & Packing Slips
1. **Navigate to `Sales > Orders`**:
   - Filter orders by fulfillment status (`Confirmed`, `Packed`, `Shipped`, `Delivered`, `Cancelled`), date range, or payment status.
2. **Fulfillment Workflow**:
   - Open any order detail to view customer address, items ordered, coupon applied, and Razorpay transaction ID.
   - Update fulfillment status: Selecting `Shipped` displays the **Courier Name** and **Tracking Number (AWB)** inputs.
   - Updating status records an entry in the visual timeline and triggers customer SMS notification.
3. **Print Packing Slip**:
   - Click **Print Packing Slip** for a thermal/A4-optimized, printer-friendly invoice slip containing full delivery details and GSTIN disclosure.

### D. Promotional Banners, Video & Home Page Layout
1. **Hero Banners (`Content > Banners`)**:
   - Create, sort, or toggle hero slides. Provide headline, promotional badge, subtext, button CTA, and optional slide image.
2. **Promotional Video (`Content > Promo Sections`)**:
   - Paste a YouTube embed link, Vimeo link, or upload an MP4 video showcasing Nilgiri estates and oil extraction.
   - Toggle Best Sellers, New Arrivals, and Festive Offers grids on or off.

### E. CMS Static Pages & Contact Enquiries
1. **Static Pages (`Content > CMS Pages`)**:
   - Edit **About Us**, **Privacy Policy**, **Terms & Conditions**, and **Shipping & Returns** directly through the admin rich text editor.
2. **Contact Inbox (`Content > Enquiries`)**:
   - Review incoming messages sent through `/contact`. Mark messages as read or delete archived enquiries.

### F. Reports & CSV Export
1. **Navigate to `Reports > Sales Reports`**:
   - View aggregated order volume, total paid revenue, and average order value (AOV) across any custom date range.
2. **CSV Export**:
   - Click **Export CSV Spreadsheet** to download an audit-ready CSV file of all filtered order records.

### G. Site Settings & Dynamic Overrides
1. **Navigate to `System > Site Settings`**:
   - **Branding**: Upload custom light and dark logo images to dynamically override filesystem defaults.
   - **Business Profile**: Update phone numbers, emails, office address, GSTIN, and FSSAI number.
   - **Operations**: Toggle guest checkout on/off, adjust low-stock warning threshold, and enable/disable transactional SMS notifications.

---

## 🛡️ 9. Security, Quality & SEO Standards

- **Strict MRP Enforcement**: Zero distributor margins stored in customer-accessible tables.
- **CSRF & Rate Limiting**: All sensitive post endpoints (checkout, authentication, contact forms) are protected by CSRF tokens and IP throttle middleware.
- **Dynamic SEO**: Auto-generated XML sitemap available at `/sitemap.xml`, standard directives at `/robots.txt`, and rich OpenGraph/Twitter Card meta tags on all pages.
- **Fast Performance**: Cached category hierarchies and cached settings ensure near-instantaneous page response times.
