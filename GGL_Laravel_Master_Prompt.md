# GGL – GOLDEN GREEN LEAF | LARAVEL E-COMMERCE MASTER PROMPT

> How to use: Paste PART A (Master Context) first. Then paste ONE phase prompt at a time (Phase 1, then 2, 3, 4).
> Attach both logo images in the first message. Wait for each phase to finish and test it before pasting the next.

---

# PART A – MASTER CONTEXT (paste this first, once)

You are a senior Laravel full-stack engineer and a high-end UI/UX designer. You will build a complete, production-ready, high-tech, premium E-Commerce website with a custom Admin Panel for the brand **Golden Green Leaf (GGL)**. I will give you the work in 4 phases. Do ONLY the phase I ask for, then stop and wait.

## A1. Business details
- Company: Sree Karkuvel Agencies (Proprietorship, owner: Subha)
- Brand: Golden Green Leaf (short: GGL)
- Address: 63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001
- Phone 1: 8089881225 | Phone 2: 8189828844
- Email: sreekarkuvelagencies@gmail.com
- Customer care: support@gglproducts.com
- GSTIN: 33FWSPS1961M1ZN (show in footer)
- FSSAI licence no.: placeholder, editable in admin Settings (show in footer)
- Trademark: use "GGL™" only. Never use the ® symbol.
- Products: Tea, Coffee, Chocolates, Wood-pressed Oils, Aval (Flakes), Seeds, Dry Fruits/Raisins, Honey, Ghee, Herbal Products, Flower Infusions
- Customers must see only MRP. Never show or store any distributor price in the storefront.

## A2. Logo and brand assets
Two logo files are attached:
1. Logo on WHITE background (use for light areas, invoices, emails)
2. Logo on BLACK background (use in the dark header, footer, hero, loading screen, admin login)

Logo description: a vertical emblem with a gold chevron (^) on top, a green two-leaf sprout, the large gold outlined letters "GGL", the text "GOLDEN GREEN LEAF" in gold, and a gold chevron (v) at the bottom.

Rules:
- Save as public/images/brand/ggl-logo-light.jpeg and ggl-logo-dark.jpeg (keep as-is; I may replace them later with transparent PNG/SVG, so reference them ONLY through one config/helper: `config('brand.logo_light')`, `config('brand.logo_dark')`).
- Do not recolor, stretch or crop the logo. Keep its aspect ratio (approx 748 x 1280, tall). In the header show a compact version (height 48–56px); in the footer/hero/login show it larger.
- Generate a favicon and apple-touch-icon from the green leaf sprout only.
- Admin Settings must allow uploading a new logo (light and dark) that overrides the config defaults.

## A3. Theme colors (extracted from the logo) – define as CSS variables AND Tailwind tokens
Primary brand = Gold, secondary = Leaf Green, base = Black.

```
/* Gold (from logo) */
--gold-900: #7A5410;
--gold-700: #A87818;   /* dark gold  */
--gold-500: #C8A858;   /* main gold  */
--gold-400: #D5AE67;
--gold-300: #E8D8B8;   /* light gold */
--gold-gradient: linear-gradient(135deg, #A87818 0%, #D5AE67 45%, #C8A858 70%, #A87818 100%);

/* Leaf Green (from logo) */
--green-800: #1F5E2E;
--green-600: #3C861E;  /* dark leaf  */
--green-500: #639C38;  /* main leaf  */
--green-400: #8AB45B;
--green-300: #A4C639;  /* lime tip   */
--green-gradient: linear-gradient(135deg, #3C861E 0%, #639C38 50%, #A4C639 100%);

/* Dark theme (DEFAULT) */
--bg: #000000;
--bg-elevated: #0B0B0B;
--surface: #141414;
--surface-glass: rgba(255,255,255,0.05);
--border: rgba(200,168,88,0.25);   /* gold hairline */
--text: #F5F1E8;
--text-muted: #A59F90;

/* Light theme (optional toggle) */
--bg-light: #FFFFFF;
--surface-light: #FAF7F0;
--text-light: #1A1A1A;

/* Status colors */
--success: #3C861E;  --warning: #D5AE67;  --danger: #C0392B;  --info: #4A90A4;
```

Color usage rules:
- Page backgrounds black/near-black; cards use glassmorphism (surface-glass + backdrop-blur + gold hairline border).
- Headings and key numbers use the gold gradient text. Primary buttons use gold gradient with black text. Secondary/"Add to Cart" success states and badges use the leaf-green gradient.
- Hover: soft gold glow (box-shadow 0 0 24px rgba(200,168,88,0.35)) and slight lift.
- Out-of-stock ribbon: muted grey/red. Discount badge: green gradient.
- Maintain WCAG AA text contrast.

## A4. Design direction (high-tech, premium)
- Luxury dark mode, glassmorphism, thin gold borders, smooth micro-interactions, subtle gradients.
- Fonts (Google Fonts): headings "Cinzel" or "Playfair Display"; body "Inter" or "Poppins".
- Hero slider with auto-play, smooth fade/slide and a light parallax effect.
- Sticky glass header with blur, animated cart badge, mobile slide-in menu.
- Product cards: image hover zoom, quick Add to Cart, Out-of-Stock ribbon, weight/size chip.
- Subtle scroll-reveal animations only (Intersection Observer). NO heavy 3D or complex motion.
- Skeleton loaders, toast notifications, animated buttons, branded loading screen using the dark logo.
- Mobile-first, fully responsive (mobile, tablet, desktop). Lazy-load images. Lighthouse-friendly.
- Admin panel: modern dark dashboard, sidebar, stat cards, clean tables, same gold/green theme.

## A5. Tech stack
- Laravel 11, PHP 8.2+, MySQL
- Blade + Tailwind CSS + Alpine.js (Vite). No heavy SPA framework.
- Customer auth (Breeze-style) with guard `web`; admin auth with separate guard `admin` and roles.
- Eloquent, migrations, seeders, factories, Form Requests, Policies, service classes.
- Image uploads via Laravel storage (`storage:link`) with thumbnail generation.
- All secrets in `.env`.

## A6. PROJECT STRUCTURE (strict – follow exactly)
Split every layer into three areas: **Shared** (used by both), **Site** (storefront only), **Admin** (admin only).
Never use the word "Global" in any PHP namespace or class name (reserved keyword). Use `Shared` in PHP. In views, routes and assets the folder/file name `global` is allowed.

### Controllers – app/Http/Controllers
- Shared/ : LocaleController, UploadController, PaymentWebhookController, base helpers
- Site/ : HomeController, CategoryController, ProductController, SearchController, CartController, CheckoutController, PaymentController, OrderController, AccountController, ContactController, PageController
- Admin/ : AuthController, DashboardController, ProductController, VariantController, StockController, CategoryController, OrderController, TrackingController, CustomerController, CouponController, ReportController, BannerController, PromoSectionController, PageController, SeoController, SettingController, EnquiryController

### Models – app/Models
- Shared/ : User, Category, Product, ProductImage, ProductVariant, Order, OrderItem, OrderStatusHistory, Payment, Coupon, Banner, PromoSection, Page, Setting
- Site/ : Cart, CartItem, Enquiry
- Admin/ : Admin, Role
Update config/auth.php (providers + guards), factories, seeders and all imports accordingly.

### Other layers
- app/Http/Requests/{Shared,Site,Admin}
- app/Http/Middleware: EnsureAdmin, EnsureCustomer, ShareSettings
- app/Services/{Shared,Site,Admin} (e.g. Shared/StockService, Shared/SmsService, Site/CheckoutService, Site/PaymentService, Admin/ReportService)
- app/Policies/{Site,Admin}

### Routes – routes/
- web.php : only loads the three files below, no route definitions inside
- global.php : shared routes (webhooks, uploads, locale)
- site.php : storefront routes, name prefix `site.`, middleware `web`
- admin.php : URL prefix `/admin`, name prefix `admin.`, middleware `web` + `auth:admin` (login routes excluded)
Register in bootstrap/app.php with `withRouting(... then: function () { ... })`.

### Views – resources/views
- global/ : layouts/base.blade.php (+ SEO meta partial), components (toast, modal, button, input, pagination, skeleton, icons), partials (flash, scripts), errors (404, 419, 500, 503 themed)
- site/ : layouts/app.blade.php (glass header, footer, mobile menu), home/ (hero-slider, promo-video, promo-sections, categories, featured), products/ (index, show, card), cart/, checkout/, orders/ (history, show, tracking-stepper), account/, auth/ (login, register), pages/ (about, privacy, terms, shipping-return, contact), search/
- admin/ : layouts/admin.blade.php (sidebar + topbar), auth/login, dashboard/, products/ (index, create, edit, variants, images), categories/, stock/, orders/ (index, show, tracking), customers/, coupons/, reports/, banners/, promo-sections/, pages/, seo/, settings/, enquiries/
Views are referenced as `site.home.index`, `admin.products.edit`, `global.components.toast`. Admin views extend `admin.layouts.admin`, site views extend `site.layouts.app`, both extend `global.layouts.base`.

### Frontend assets (Vite)
- resources/css: global.css (design tokens above, glass utilities), site.css, admin.css
- resources/js: global.js (Alpine setup, toast helper), site.js (slider, cart, scroll reveal), admin.js (tables, image preview)
- vite.config.js: separate inputs; site layout loads global+site, admin layout loads global+admin.

### Rules
- Never put admin logic in a Site controller or vice versa.
- Anything used by both goes in Shared; do not duplicate.
- Include the final folder tree in the README.

## A7. Scope – build ONLY these (no extras)
**Storefront:** responsive design; home page (banner slider, promo video, offers/new arrivals/best sellers, featured products, category showcase); header/footer; category pages; product details page; product variants (size/weight with price per variant); out-of-stock display; cart; checkout; customer registration/login/profile; guest checkout (admin toggle); ONE online payment gateway (Razorpay) via PaymentService; order history; order status tracking (Confirmed, Packed, Shipped, Delivered stepper); courier name + tracking number display; order confirmation SMS (provider-agnostic service, credentials in .env); product search; basic filters/sorting (category, price, availability); contact page + enquiry form; About/Privacy/Terms/Shipping-Return pages; basic SEO (editable title, meta description, image alt text).

**Admin:** secure login; dashboard (orders, pending, products, low-stock, customers, revenue, recent orders); product add/edit/delete with multiple images; variants; stock update (auto-decrease on order); low/zero stock list with configurable threshold; category management; order management and status update; courier + tracking entry; customer list; basic coupons (percent/flat, min order, expiry, usage limit); basic order reports with date filter; home page content management (banners, promo video, promo sections); page content management; SEO fields; site settings (logos, contact details, social links, FSSAI no., guest checkout toggle, low-stock threshold); contact enquiries list.

**DO NOT BUILD:** mobile app, ERP/accounting integration, WhatsApp API, live GPS tracking, courier API integration, multi-vendor marketplace, loyalty points, advanced analytics, advanced faceted search, complex 3D animations.

## A8. Security and quality (all phases)
CSRF, validation on every form via Form Requests, password hashing, login rate limiting, authorization policies, image upload validation (type + size), no raw SQL, themed 404/500 pages, clean readable code with comments on non-obvious logic.

## A9. How to work
Reply "Ready" after reading this. Then wait for me to send a phase. For each phase: list what you will create, create it, then give me (1) the exact commands to run, (2) how to test it, (3) what the next phase will do. Stop after the phase.

---

# PART B – PHASE PROMPTS (paste one at a time)

## PHASE 1 – Foundation, structure, design system, auth

```
START PHASE 1 ONLY.

1. Create a fresh Laravel 11 project and configure .env.example (APP_NAME="Golden Green Leaf", MySQL, mail, RAZORPAY_KEY, RAZORPAY_SECRET, SMS_PROVIDER, SMS_API_KEY, SMS_SENDER_ID).
2. Install and configure Tailwind CSS, Alpine.js and Vite with the separate global/site/admin inputs.
3. Create the COMPLETE Shared / Site / Admin folder skeleton exactly as in A6 (controllers, models, requests, services, policies, views, css, js), with empty but valid base files and correct namespaces.
4. Wire routes: web.php loads routes/global.php, routes/site.php and routes/admin.php via bootstrap/app.php, with the prefixes, names and middleware from A6.
5. Auth: customer guard `web` (register, login, logout, forgot password, profile edit) under Site; admin guard `admin` with Admin and Role models, EnsureAdmin middleware, separate admin login at /admin/login, rate limited. Seed one super admin (email + password printed in README) and the roles super_admin, manager, staff.
6. Design system: implement ALL theme tokens from A3 in resources/css/global.css and tailwind.config.js (colors gold/green/surface/text, gradients, glass utility classes, glow shadows, fonts from A4). Add dark mode default with an optional light toggle (Alpine, remembered in localStorage).
7. Brand: create config/brand.php (name, logo_light, logo_dark, favicon, contact details from A1). Copy the two attached logos into public/images/brand/. Generate favicon + apple-touch-icon from the leaf.
8. Layouts: global.layouts.base (SEO meta partial, fonts, assets), site.layouts.app (sticky glass header with dark logo, nav, search icon, cart badge, account menu, mobile slide-in menu; footer with logo, contact details, GSTIN, FSSAI, useful links, social links) and admin.layouts.admin (collapsible sidebar, topbar, theme-matched).
9. Global components: toast, modal, button (gold gradient + green variants), input, skeleton loader, pagination, flash messages, themed error pages.
10. A branded loading screen using the dark logo (fade out on page load).
11. Placeholder pages: a styled home page showing the design system (buttons, cards, colors) and an admin dashboard shell, so I can visually check the theme.

Deliver: commands to run, test steps, folder tree, and a short summary. Then STOP.
```

## PHASE 2 – Catalog and admin product management

```
START PHASE 2 ONLY (Phase 1 is complete and tested).

1. Database migrations, models (in the correct Shared/Site/Admin folders), relationships, factories and seeders for: categories (parent/child, slug, image, sort order, active), products (name, slug, description, ingredients, shelf life, HSN code, MRP, sku, is_featured, is_new, is_best_seller, status, SEO fields), product_images (multiple, sort, alt text), product_variants (label like "100 g" / "500 ml", sku, price, stock, is_default).
2. Admin: category CRUD with image and ordering; product CRUD with multi-image upload (thumbnails, reorder, alt text), variant management, SEO fields; stock management screen (inline stock update per variant); low/zero stock list with threshold from settings; server-side validation via Form Requests; search + filter + pagination in admin tables.
3. Storefront: category pages (grid with image, name, price, weight chip, Out-of-Stock ribbon), product details page (image gallery with zoom, description, variant selector that updates price and stock live via Alpine, Add to Cart button disabled when stock is 0), related products.
4. Product search (name/keyword) with a live suggestion dropdown, plus basic filters (category, price range, availability) and sorting (price low-high, high-low, newest).
5. Seeders: create these categories: Tea (CTC Leaf, Green Leaf, Black Leaf, Flavour Tea, Luxury Tea, Aroma Tea, Fruit Tea), Flower Infusions, Coffee (Filter Coffee, Flavour Coffee), Chocolates, Wood-pressed Oils, Aval / Flakes (Rice, Millets, Pulses, Grains), Seeds, Dry Fruits & Raisins, Honey / Ghee / Nattusarkarai, Herbal Products. Add about 25 sample products with variants and placeholder images, MRP only.
6. Also create an artisan command `php artisan products:import {file}` that imports products from a CSV with columns: category, name, size_label, hsn, mrp, stock, description. (I will provide my cleaned data later.)

Deliver: commands, test steps, summary. Then STOP.
```

## PHASE 3 – Cart, checkout, payment, orders, tracking, SMS

```
START PHASE 3 ONLY (Phases 1–2 are complete and tested).

1. Cart (Site): session cart for guests and database cart for logged-in users, merged at login; add, remove, update quantity per variant; stock validation; animated cart badge; mini-cart drawer; full cart page with coupon field and order summary.
2. Coupons (Shared model + Admin CRUD): percent or flat, minimum order value, expiry date, usage limit, active flag; validation service applied in cart/checkout.
3. Checkout (Site): customer details, delivery address (name, phone, address lines, city, state, pincode), order summary, guest checkout allowed only if the admin setting is ON, create the order inside a DB transaction, reduce stock via StockService, prevent overselling.
4. Payment: PaymentService with Razorpay (create order, verify signature, webhook in Shared/PaymentWebhookController). Payment statuses: pending, paid, failed. Keys from .env. Order is confirmed only after successful verification. Failed payments show a retry option.
5. Orders: order number format GGL-YYYYMMDD-XXXX; order_items snapshot product name, variant, price; order_status_history table. Statuses: Confirmed, Packed, Shipped, Delivered (plus Cancelled).
6. Customer area: order history, order detail page with a visual status stepper (Confirmed, Packed, Shipped, Delivered) in the gold/green theme, and courier name + tracking number shown when the admin enters them.
7. Admin orders: list with filters (status, date, payment), order detail, status update (writes history), courier name + tracking number form, print-friendly order slip.
8. SMS: Shared/SmsService with an interface and a configurable provider driver (credentials in .env). Send an order confirmation SMS after successful order placement, with a Log driver for local testing and a template placeholder (DLT template ID configurable). Failures must not break the order.
9. Thank-you page after order, and a styled order-failed page.

Deliver: commands, .env keys needed, test steps (including Razorpay test mode), summary. Then STOP.
```

## PHASE 4 – Home page, content, SEO, reports, polish

```
START PHASE 4 ONLY (Phases 1–3 are complete and tested).

1. Home page (Site), fully managed from Admin:
   - Hero banner slider (multiple banners with image, headline, subtext, button link, sort order, active flag; auto-play, fade/slide, light parallax).
   - Promotional video section (uploaded MP4 or YouTube/Vimeo embed link, with poster image and lazy loading).
   - Promotional sections: Offers, New Arrivals, Best Sellers (admin picks products or toggles flags).
   - Featured products and a category showcase grid with hover effects.
   - A brand story strip using the leaf motif and gold dividers.
   - Scroll-reveal animations (moderate only).
2. Admin content management: banners CRUD, promo video settings, promo sections, page editor (simple rich text) for About Us, Privacy Policy, Terms, Shipping/Return Policy; Contact page with enquiry form saved to the database; admin enquiries list (mark as read).
3. Basic SEO: editable meta title, meta description and image alt text for home, category, product and static pages; clean slugs; auto-generated sitemap.xml and robots.txt; Open Graph tags using the logo.
4. Admin dashboard: stat cards (total orders, pending orders, products, low-stock count, customers, revenue), recent orders table, a simple 7-day orders chart (lightweight, no heavy library).
5. Customer management: list with search, customer detail with their orders.
6. Basic order reports: order list with totals and status, date range filter, CSV export.
7. Site settings (Admin): upload light/dark logo (overrides config), contact details, social links, GSTIN, FSSAI number, guest checkout toggle, low-stock threshold, SMS enable/disable.
8. Polish: skeleton loaders, 404/500 pages, accessibility (alt text, focus states, contrast), lazy-loaded images, caching of settings/categories, Lighthouse-friendly performance, mobile QA pass on every page.
9. Write the README: setup steps (composer install, cp .env.example .env, key:generate, migrate --seed, storage:link, npm install, npm run build), .env keys, full folder tree, admin login details, and a short admin user guide (how to add a product, update stock, process an order, create a coupon, change banners).

Deliver: commands, test checklist, summary. Then STOP.
```

---

# PART C – OPTIONAL FOLLOW-UP PROMPTS

**Bug fix:** "Here is the error: [paste]. Fix it without changing the Shared/Site/Admin structure."

**Design polish:** "Review the [page name] page against the theme in A3/A4. Improve spacing, contrast, hover states and mobile layout. Do not change the logic."

**Import my products:** "Here is my cleaned products CSV: [paste]. Make products:import work with it and run through any validation problems."
