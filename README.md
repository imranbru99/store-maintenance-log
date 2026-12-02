# Juniperlane

Store Maintenance Log at Juniperlane is how a Busan shop opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Juniperlane](docs/screenshots/dashboard.svg)

Store Maintenance Log is the retail desk Juniperlane runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperlane
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0036`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperlane and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 136 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperlane uses Store Maintenance Log to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0036`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperlane only.

## Books

### Store Maintenance Log

Table `b0036_record`.

- **Asset** (`asset_code`, string)
- **Fault** (`fault_title`, string)
- **Reported** (`reported_on`, date)
- **Repair cost** (`repair_cost`, decimal)
- **Counter** (`counter_name`, string)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Store Maintenance Log record 1 · Hana Suzuki · Juniperlane · 724.00
- Store Maintenance Log record 2 · Kenji Sato · Juniperlane · 748.00
- Store Maintenance Log record 3 · Mei Suzuki · Juniperlane · 772.00
- Store Maintenance Log record 4 · Sora Sato · Juniperlane · 796.00

### Accounts · Store Maintenance Log

Table `b0036_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Customer since** (`since_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Store Maintenance Log party 1 · Minh Suzuki · Juniperlane · 735.00
- Store Maintenance Log party 2 · Aya Sato · Juniperlane · 759.00
- Store Maintenance Log party 3 · Wei Suzuki · Juniperlane · 783.00
- Store Maintenance Log party 4 · Haruto Sato · Juniperlane · 807.00

### Money · Juniperlane

Table `b0036_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Store Maintenance Log cash 1 · Linh Suzuki · Juniperlane · 746.00
- Store Maintenance Log cash 2 · Jiwoo Sato · Juniperlane · 770.00
- Store Maintenance Log cash 3 · An Suzuki · Juniperlane · 794.00
- Store Maintenance Log cash 4 · Riku Sato · Juniperlane · 818.00

### Crew · Busan

Table `b0036_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Store Maintenance Log crew 1 · Hana Suzuki Juniperlane · Juniperlane · 757.00
- Store Maintenance Log crew 2 · Kenji Sato Juniperlane · Juniperlane · 781.00
- Store Maintenance Log crew 3 · Mei Suzuki Juniperlane · Juniperlane · 805.00
- Store Maintenance Log crew 4 · Sora Sato Juniperlane · Juniperlane · 829.00

### Suppliers · Store Maintenance Log

Table `b0036_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Store Maintenance Log supply 1 · Minh Suzuki Juniperlane · Juniperlane · 768.00
- Store Maintenance Log supply 2 · Aya Sato Juniperlane · Juniperlane · 792.00
- Store Maintenance Log supply 3 · Wei Suzuki Juniperlane · Juniperlane · 816.00
- Store Maintenance Log supply 4 · Haruto Sato Juniperlane · Juniperlane · 840.00

### Diary · Juniperlane

Table `b0036_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Store Maintenance Log diary 1 · Linh Suzuki Juniperlane · Juniperlane · 779.00
- Store Maintenance Log diary 2 · Jiwoo Sato Juniperlane · Juniperlane · 803.00
- Store Maintenance Log diary 3 · An Suzuki Juniperlane · Juniperlane · 827.00
- Store Maintenance Log diary 4 · Riku Sato Juniperlane · Juniperlane · 851.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperlane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Juniperlane | manager@store-maintenance-log.test | password | Money, crew, and suppliers |
| Kenji Sato Juniperlane | staff@store-maintenance-log.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Store Maintenance Log**. The first sample already there is “Store Maintenance Log record 1 · Hana Suzuki · Juniperlane”.
3. The lead checks **Money · Juniperlane** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Store Maintenance Log**.
5. The day closes with a line on **Diary · Juniperlane**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperlane uses it for the desk assistant: draft a reply, summarize **Diary · Juniperlane**, or turn a retail note into a customer message in the language of South Korea.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Juniperlane uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `JUNI-0036`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Store Maintenance Log stay readable in the local script. A post, a knowledge article, or a record title from **Store Maintenance Log** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperlane in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

