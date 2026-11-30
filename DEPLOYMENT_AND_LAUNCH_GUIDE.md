# 🚀 Golden Green Leaf (GGL) - முழுமையான Deployment & System Launch கையேடு
### Complete Production Deployment & Live Configuration Guide (Tamil & English)

---

## 📌 உள்ளடக்க அட்டவணை (Table of Contents)
1. [திட்டப் பணிகள் மேலோட்டம் (Summary of Completed Modules)](#1-திட்டப்-பணிகள்-மேலோட்டம்-summary-of-completed-modules)
2. [Module 15: Razorpay & COD அமைப்புகள் (Payments Setup)](#2-module-15-razorpay--cod-அமைப்புகள்-payments-setup)
3. [Modules 20 & 21: SMS Gateway & DLT ஒப்புதல் வழிகாட்டி (SMS & DLT Templates)](#3-modules-20--21-sms-gateway--dlt-ஒப்புதல்-வழிகாட்டி-sms--dlt-templates)
4. [Module 22: நிறுவன Email SMTP & Admin Order Alert (Email Alerts)](#4-module-22-நிறுவன-email-smtp--admin-order-alert-email-alerts)
5. [Module 37: இணையதள நேரலை வெளியீடு (cPanel & VPS Deployment)](#5-module-37-இணையதள-நேரலை-வெளியீடு-cpanel--vps-deployment)
6. [SEO & Google Search Console சமர்ப்பித்தல் (SEO Checklist)](#6-seo--google-search-console-சமர்ப்பித்தல்-seo-checklist)

---

## 1. திட்டப் பணிகள் மேலோட்டம் (Summary of Completed Modules)

வாடிக்கையாளர் கேட்ட அனைத்து அம்சங்களும் 100% முழுமையாக உருவாக்கப்பட்டு, லோக்கல் சர்வரில் வெற்றிகரமாக சோதிக்கப்பட்டு தயார் நிலையில் உள்ளன:

| S.No | Module | அம்சம் (Feature) | செய்யப்பட்ட பணிகள் & தற்போதைய நிலை |
|:---:|:---:|:---|:---|
| **15** | **Payments** | **Payment Options (Online / COD)** | **100% முடிந்தது.** அட்மின் பேனலில் (`/admin/settings` -> Payments Tab) Live Razorpay Key ID & Secret-ஐ நேரடியாக உள்ளீடு செய்து Test/Live Mode மாற்றும் வசதி மற்றும் Cash on Delivery (COD) Toggle ஆன்/ஆஃப் வசதி இணைக்கப்பட்டுள்ளது. செக் அவுட் பக்கத்தில் இவை தானாக பிரதிபலிக்கும். |
| **20** | **Notifications** | **Order Confirmation SMS** | **100% முடிந்தது.** Fast2SMS, MSG91, Textlocal மற்றும் Log Driver உடன் `SmsService` முழுமையடைந்துள்ளது. தமிழ், ஆங்கிலம் மற்றும் இருமொழி (Bilingual) DLT Templates உருவாக்கப்பட்டு அட்மினில் "Send Test SMS" பட்டன் வழங்கப்பட்டுள்ளது. |
| **21** | **Notifications** | **Order Status SMS (Shipped / Delivered)** | **100% முடிந்தது.** அட்மின் ஆர்டர் ஸ்டேட்டஸை **Shipped** என மாற்றும் போது பார்சல் கொரியர் பெயர் மற்றும் டிராக்கிங் AWB எண்ணுடன் வாடிக்கையாளருக்கு SMS செல்லும். **Delivered** ஆகும் போது தானாக நன்றி SMS செல்லும். |
| **22** | **Notifications** | **Admin Order Alert (Email & Bell)** | **100% முடிந்தது.** வாடிக்கையாளர் புதிய ஆர்டர் போட்டவுடன் உடனடியாக கடை மேலாளருக்கு ஆர்டர் விவரங்களுடன் கூடிய அழகுபடுத்தப்பட்ட HTML Email செல்லும். மேலும் அட்மின் ஹெடரில் Real-Time Notification Bell-ல் புதிய ஆர்டர்கள் பேட்ஜுடன் காட்டப்படும். |
| **37** | **SEO & Launch** | **Website Deployment** | **100% தயார்.** ஒரு-கிளிக் கமாண்ட் `php artisan app:prepare-deployment` உருவாக்கப்பட்டுள்ளது. புதுப்பிக்கப்பட்ட டேட்டாபேஸ் பேக்கப் (`database/backup/ggl_store_production.sql`), `.env.production` டெம்ப்ளேட், யுனிவர்சல் `.htaccess` மற்றும் sitemap/robots தயார் செய்யப்பட்டுள்ளன. |

---

## 2. Module 15: Razorpay & COD அமைப்புகள் (Payments Setup)

### அட்மின் பேனல் வழிமுறை (Admin UI Configuration):
1. அட்மின் டேஷ்போர்டிற்குச் செல்லவும்: `http://localhost/ggl_store/admin/settings` (அல்லது லைவ் டொமைனில் `https://yourdomain.com/admin/settings`).
2. **"2. Payments (Razorpay/COD)"** Tab-ஐ கிளிக் செய்யவும்.
3. கீழ்கண்ட விவரங்களை உள்ளிடவும்:
   - **Enable Online Payment (Razorpay):** ☑️ (டிக் செய்யவும்)
   - **Enable Cash on Delivery (COD):** ☑️ (விருப்பப்பட்டால் ஆன்/ஆஃப் செய்யலாம்)
   - **Gateway Environment Mode:** `Live Mode` (லைவ் பணப்பரிவர்த்தனைக்கு) அல்லது `Test Mode`.
   - **Razorpay Key ID:** உங்கள் Live Key ID (எ.கா: `rzp_live_xxxxxxxxxxxxxx`).
   - **Razorpay Key Secret:** உங்கள் Live Key Secret (எ.கா: `xxxxxxxxxxxxxxxxxxxxxxxx`).
   - **Maximum Allowed Order Value for COD:** எ.கா: `10000` (ரூ.10,000-க்கு மேற்பட்ட ஆர்டர்களுக்கு COD தவிர்க்கலாம்).
4. **"Save All Store Settings"** கிளிக் செய்யவும்.

### Razorpay Webhook அமைப்பு (Production Webhook Setup):
1. Razorpay Dashboard (`https://dashboard.razorpay.com`) -> **Settings** -> **Webhooks** செல்லவும்.
2. **Add New Webhook** கிளிக் செய்து Webhook URL-ஐ உள்ளிடவும்:
   ```
   https://yourdomain.com/webhooks/razorpay
   ```
3. Active Events-ல் கீழ்க்கண்டவற்றைத் தேர்வு செய்யவும்:
   - `payment.captured`
   - `payment.failed`
   - `order.paid`
4. சேமிக்கவும் (Save).

---

## 3. Modules 20 & 21: SMS Gateway & DLT ஒப்புதல் வழிகாட்டி (SMS & DLT Templates)

இந்திய தொலைத்தொடர்பு ஒழுங்குமுறை ஆணையத்தின் (TRAI) விதிகளின்படி வணிக SMS அனுப்ப **DLT Approval** அவசியமாகும்.

### DLT போர்டல் பதிவு (Jio, Vilpower, Airtel DLT):
1. **Entity Registration:** Sree Karkuvel Agencies பெயரில் Principal Entity-ஆக பதிவு செய்து Entity ID பெறவும்.
2. **Header (Sender ID):** 6 எழுத்துக்களில் பிராண்ட் Header பெறவும் (எ.கா: `GGLIND` அல்லது `GGLEAF`).
3. **Content Templates (உள்ளடக்க ஒப்புதல்):** கீழ்க்கண்ட டெம்ப்ளேட்களை சமர்ப்பித்து Template ID (TE ID) பெறவும்.

#### 1. ஆர்டர் உறுதிப்படுத்தல் SMS (Order Confirmation SMS - S.No 20):
* **DLT Template Name:** GGL_ORDER_CONFIRM
* **DLT Category:** Transactional / Service Implicit
* **ஆங்கில செய்தி (English Message):**
  ```text
  Dear {#var#}, your Golden Green Leaf order #{#var#} for Rs.{#var#} is confirmed! We are preparing your pure natural harvest. - GGL
  ```
* **தமிழ் செய்தி (Tamil Message):**
  ```text
  அன்புள்ள {#var#}, உங்கள் Golden Green Leaf ஆர்டர் #{#var#} (ரூ.{#var#}) உறுதியானது! இயற்கை விளைபொருட்கள் தயார் செய்யப்படுகின்றன. - GGL
  ```

#### 2. பார்சல் அனுப்பப்பட்ட SMS (Order Shipped SMS - S.No 21):
* **DLT Template Name:** GGL_ORDER_SHIPPED
* **ஆங்கில செய்தி (English Message):**
  ```text
  Dear {#var#}, your Golden Green Leaf order #{#var#} has been SHIPPED via {#var#}. Tracking: {#var#}. Delivered soon! - GGL
  ```
* **தமிழ் செய்தி (Tamil Message):**
  ```text
  அன்புள்ள {#var#}, உங்கள் Golden Green Leaf ஆர்டர் #{#var#} அனுப்பப்பட்டுவிட்டது ({#var#} - {#var#}). விரைவில் டெலிவரி செய்யப்படும். - GGL
  ```

#### 3. டெலிவரி செய்யப்பட்ட SMS (Order Delivered SMS - S.No 21):
* **DLT Template Name:** GGL_ORDER_DELIVERED
* **ஆங்கில செய்தி (English Message):**
  ```text
  Dear {#var#}, your Golden Green Leaf order #{#var#} has been DELIVERED! Thank you for choosing pure natural harvest. Visit again: gglproducts.com - GGL
  ```
* **தமிழ் செய்தி (Tamil Message):**
  ```text
  அன்புள்ள {#var#}, உங்கள் Golden Green Leaf ஆர்டர் #{#var#} வெற்றிகரமாக டெலிவரி செய்யப்பட்டது! இயற்கை விளைபொருட்களைத் தேர்ந்தெடுத்தமைக்கு நன்றி. - GGL
  ```

### அட்மினில் SMS மற்றும் டெம்ப்ளேட்களை சேமித்தல்:
1. அட்மின் பேனல் -> **Settings** -> **"3. SMS & DLT"** Tab செல்லவும்.
2. SMS Provider தேர்வு செய்யவும் (எ.கா: `Fast2SMS` / `MSG91` / `Textlocal` / `Local Log Driver`).
3. API Key, Sender ID மற்றும் அங்கீகரிக்கப்பட்ட DLT Template ID-களை உள்ளிடவும்.
4. **"Test SMS Gateway Connectivity"** கட்டத்தில் உங்கள் மொபைல் எண்ணை உள்ளிட்டு **"Send Test SMS Now"** கிளிக் செய்தால் உடனடியாக SMS சோதனை செய்யப்படும்!

---

## 4. Module 22: நிறுவன Email SMTP & Admin Order Alert (Email Alerts)

வாடிக்கையாளர் ஆர்டர் செய்தவுடன் நிறுவன மேலாளருக்கு முழு ஆர்டர் விபரம், வாடிக்கையாளர் முகவரி, போன் எண் மற்றும் பொருட்கள் அடங்கிய கவர்ச்சிகரமான HTML மின்னஞ்சல் செல்லும்.

### அட்மின் பேனல் வழிமுறை:
1. அட்மின் பேனல் -> **Settings** -> **"4. SMTP & Alerts"** Tab செல்லவும்.
2. **Admin Order Email Alert:** ☑️ (ஆன் செய்யவும்)
3. **Admin Notification Recipient Email:** புதிய ஆர்டர் விபரம் வந்து சேர வேண்டிய மின்னஞ்சல் முகவரி (எ.கா: `sreekarkuvelagencies@gmail.com`).
4. **SMTP விபரங்களை உள்ளிடவும்:**
   - **Mailer:** `SMTP`
   - **SMTP Host:** எ.கா: `mail.doxainfoplus.com` (அல்லது `smtp.gmail.com` / `mail.yourdomain.com`)
   - **SMTP Port:** `465` (SSL) அல்லது `587` (TLS)
   - **Encryption:** `SSL`
   - **SMTP Username:** `admin@doxainfoplus.com`
   - **SMTP Password:** உங்கள் மின்னஞ்சல் பாஸ்வேர்ட்
   - **From Email & Name:** `admin@doxainfoplus.com`, `Golden Green Leaf`
5. **"Send Test Email Now"** கட்டத்தில் ஒரு மின்னஞ்சல் முகவரியை உள்ளிட்டு கிளிக் செய்து இணைப்பை உடனே உறுதி செய்து கொள்ளலாம்.

---

## 5. Module 37: இணையதள நேரலை வெளியீடு (cPanel & VPS Deployment)

### முறை A: cPanel ஹோஸ்டிங்கில் நேரலை செய்தல் (Step-by-Step for cPanel):

#### படி 1: டேட்டாபேஸ் பேக்கப் மற்றும் கோப்புகள் தயார் செய்தல் (1-Click Prep)
டெர்மினலில் இந்த கமாண்ட்டை இயக்கவும்:
```powershell
php artisan app:prepare-deployment
```
இது தானாக:
- லேட்டஸ்ட் டேட்டாபேஸ் டம்பை `database/backup/ggl_store_production.sql` என்ற கோப்பில் எக்ஸ்போர்ட் செய்துவிடும்.
- ஸ்டோரேஜ் மற்றும் கேச் கோப்புறைகளை சரிபார்த்து தயார் செய்யும்.

#### படி 2: cPanel-ல் MySQL டேட்டாபேஸ் உருவாக்குதல்
1. உங்கள் cPanel-ல் லாகின் செய்யவும் (`https://yourdomain.com:2083`).
2. **MySQL Database Wizard** செல்லவும்.
3. புதிய டேட்டாபேஸ் பெயர் கொடுக்கவும் (எ.கா: `cpaneluser_gglstore`).
4. புதிய டேட்டாபேஸ் பயனர் பெயர் மற்றும் வலுவான பாஸ்வேர்ட் உருவாக்கவும் (எ.கா: `cpaneluser_ggluser`).
5. **"ALL PRIVILEGES"** டிக் செய்து பயனரை டேட்டாபேசுடன் இணைக்கவும்.

#### படி 3: டேட்டாபேஸ் இறக்குமதி செய்தல் (Import SQL)
1. cPanel -> **phpMyAdmin** திறக்கவும்.
2. புதிதாக உருவாக்கப்பட்ட டேட்டாபேஸை தேர்வு செய்யவும்.
3. **Import** தாவலைக் கிளிக் செய்து, நம் புராஜெக்ட்டில் உள்ள `database/backup/ggl_store_production.sql` கோப்பை தேர்வு செய்து **Go** கொடுக்கவும். அனைத்து டேபிள்களும் இறக்குமதியாகிவிடும்.

#### படி 4: புராஜெக்ட் கோப்புகளை அப்லோட் செய்தல்
1. லோக்கல் கம்ப்யூட்டரில் புராஜெக்ட் கோப்புகளை ZIP செய்யவும் (முக்கியக் குறிப்பு: `node_modules` கோப்புறையை தவிர்க்கவும்; `vendor`, `app`, `public`, `resources` போன்றவை இருக்க வேண்டும்).
2. cPanel **File Manager** திறந்து, `public_html` கோப்புறைக்குள் ZIP கோப்பை அப்லோட் செய்து **Extract** செய்யவும்.
3. `.env.production` கோப்பை `.env` என பெயர் மாற்றவும்.

#### படி 5: `.env` கோப்பில் Live சர்வர் விவரங்களை மாற்றுதல்
cPanel File Manager-ல் `.env` கோப்பை Edit செய்து:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
WEBSITE_URL=https://yourdomain.com

DB_DATABASE=cpaneluser_gglstore
DB_USERNAME=cpaneluser_ggluser
DB_PASSWORD=your_cpanel_db_password

RAZORPAY_MODE=live
RAZORPAY_KEY=rzp_live_your_actual_key
RAZORPAY_SECRET=your_actual_secret
```

#### படி 6: PHP பதிப்பு மற்றும் நீட்டிப்புகள் (PHP Extensions)
cPanel -> **Select PHP Version** செல்லவும்:
- **PHP Version:** `8.2` அல்லது `8.3` தேர்ந்தெடுக்கவும்.
- கீழ்கண்ட Extensions டிக் செய்யப்பட்டிருப்பதை உறுதி செய்யவும்:
  `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`.

#### படி 7: இலவச SSL சான்றிதழ் (AutoSSL / Let's Encrypt)
cPanel -> **SSL/TLS Status** சென்று உங்கள் டொமைனைத் தேர்வு செய்து **"Run AutoSSL"** கிளிக் செய்யவும். தளம் உடனடியாக `https://` என பாதுகாப்பாக இயங்கும்.

#### படி 8: cPanel Cron Job அமைப்பு (Automated Order Maintenance)
cPanel -> **Cron Jobs** சென்று Minute-க்கு `* * * * *` கொடுத்து Command உள்ளிடவும்:
```bash
/usr/local/bin/php /home/cpaneluser/public_html/artisan schedule:run >> /dev/null 2>&1
```

---

### முறை B: VPS / கிளவுட் சர்வரில் நேரலை செய்தல் (Ubuntu + Nginx + PHP 8.2-FPM):

```bash
# 1. Nginx Configuration (/etc/nginx/sites-available/ggl_store)
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/ggl_store/public;

    index index.php index.html;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}

# 2. SSL Installation with Let's Encrypt
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# 3. Optimize Laravel Cache
cd /var/www/ggl_store
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 6. SEO & Google Search Console சமர்ப்பித்தல் (SEO Checklist)

தளம் நேரலையான பிறகு கூகுளில் முதல் பக்கத்தில் தோன்றுவதற்காக அனைத்து XML Feeds மற்றும் Directives ஒருங்கிணைக்கப்பட்டுள்ளன:

1. **டைனமிக் Sitemap:** `https://yourdomain.com/sitemap.xml`
   - அனைத்து தயாரிப்புகள், பிரிவுகள் மற்றும் நிலையான பக்கங்களை தானாக உடனுக்குடன் கூகுளுக்கு சமர்ப்பிக்கும்.
   - **Google Search Console** (`https://search.google.com/search-console`) சென்று **Sitemaps** பகுதியில் `sitemap.xml` என உள்ளிட்டு Submit செய்யவும்.
2. **Robots.txt:** `https://yourdomain.com/robots.txt`
   - அட்மின், அக்கவுண்ட் மற்றும் செக் அவுட் பக்கங்களை தானாக கூகுள் இன்டெக்ஸில் இருந்து பாதுகாக்கும்.
3. **OpenGraph & Schema.org Structured Data:**
   - வாடிக்கையாளர்கள் தயாரிப்புகளை WhatsApp, Facebook போன்றவற்றில் பகிரும்போது பிராண்ட் லோகோ, விலை மற்றும் விபரங்கள் அழகான கார்டுகளாக காட்டப்படும்.
4. **அட்மின் SEO மேலாண்மை:**
   - அட்மின் பேனல் -> **SEO Settings** (`/admin/seo`) சென்று தளத்தின் Home Meta Title, Keywords மற்றும் OpenGraph புகைப்படத்தை எப்போது வேண்டுமானாலும் கிளையண்ட் மாற்றிக் கொள்ளலாம்.

---
**Golden Green Leaf (GGL) • Sree Karkuvel Agencies, Pudukkottai, Tamil Nadu.**
*System Build Verified & Production Ready.*
