# Copperpost

Copperpost keeps Supplier Manager Farm on one screen so a agriculture team in Dhaka can see jobs, stock, and cash together.

![Dashboard of Copperpost](docs/screenshots/dashboard.svg)

Supplier Manager Farm is the agriculture desk Copperpost runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperpost
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0507`
- Three roles: owner, lead, and floor
- Sample rows that name Copperpost and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 607 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperpost uses Supplier Manager Farm to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0507`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperpost only.

## Books

### Supplier Manager Farm

Table `b0507_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Supplier Manager Farm record 1 · Amina Sultana Copperpost · Copperpost · 73.00
- Supplier Manager Farm record 2 · Yusuf Hossain Copperpost · Copperpost · 97.00
- Supplier Manager Farm record 3 · Noor Sultana Copperpost · Copperpost · 121.00
- Supplier Manager Farm record 4 · Farid Hossain Copperpost · Copperpost · 145.00

### Accounts · Supplier Manager Farm

Table `b0507_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Supplier Manager Farm party 1 · Hana Sultana Copperpost · Copperpost · 84.00
- Supplier Manager Farm party 2 · Imran Hossain Copperpost · Copperpost · 108.00
- Supplier Manager Farm party 3 · Sadia Sultana Copperpost · Copperpost · 132.00
- Supplier Manager Farm party 4 · Rahim Hossain Copperpost · Copperpost · 156.00

### Money · Copperpost

Table `b0507_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Supplier Manager Farm cash 1 · Lamia Sultana Copperpost · Copperpost · 95.00
- Supplier Manager Farm cash 2 · Kabir Hossain Copperpost · Copperpost · 119.00
- Supplier Manager Farm cash 3 · Nusrat Sultana Copperpost · Copperpost · 143.00
- Supplier Manager Farm cash 4 · Tariq Hossain Copperpost · Copperpost · 167.00

### Crew · Dhaka

Table `b0507_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Supplier Manager Farm crew 1 · Amina Sultana Copperpost · Copperpost · 106.00
- Supplier Manager Farm crew 2 · Yusuf Hossain Copperpost · Copperpost · 130.00
- Supplier Manager Farm crew 3 · Noor Sultana Copperpost · Copperpost · 154.00
- Supplier Manager Farm crew 4 · Farid Hossain Copperpost · Copperpost · 178.00

### Suppliers · Supplier Manager Farm

Table `b0507_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Supplier Manager Farm supply 1 · Hana Sultana Copperpost · Copperpost · 117.00
- Supplier Manager Farm supply 2 · Imran Hossain Copperpost · Copperpost · 141.00
- Supplier Manager Farm supply 3 · Sadia Sultana Copperpost · Copperpost · 165.00
- Supplier Manager Farm supply 4 · Rahim Hossain Copperpost · Copperpost · 189.00

### Diary · Copperpost

Table `b0507_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Supplier Manager Farm diary 1 · Lamia Sultana Copperpost · Copperpost · 128.00
- Supplier Manager Farm diary 2 · Kabir Hossain Copperpost · Copperpost · 152.00
- Supplier Manager Farm diary 3 · Nusrat Sultana Copperpost · Copperpost · 176.00
- Supplier Manager Farm diary 4 · Tariq Hossain Copperpost · Copperpost · 200.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperpost Owner | admin@example.com | password | Every book, settings, and users |
| Amina Sultana Copperpost | manager@supplier-manager-farm.test | password | Money, crew, and suppliers |
| Yusuf Hossain Copperpost | staff@supplier-manager-farm.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supplier Manager Farm**. The first sample already there is “Supplier Manager Farm record 1 · Amina Sultana Copperpost · Copperpost”.
3. The lead checks **Money · Copperpost** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Supplier Manager Farm**.
5. The day closes with a line on **Diary · Copperpost**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperpost uses it for the desk assistant: draft a reply, summarize **Diary · Copperpost**, or turn a agriculture note into a customer message in the language of Bangladesh.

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

Copperpost uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `COPP-0507`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supplier Manager Farm stay readable in the local script. A post, a knowledge article, or a record title from **Supplier Manager Farm** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperpost in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

