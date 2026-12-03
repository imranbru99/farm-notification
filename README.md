# Metropost

Metropost's Farm Notification is the agriculture record: a customer, a job, a price, and the person who did the work.

![Dashboard of Metropost](docs/screenshots/dashboard.svg)

Farm Notification is the agriculture desk Metropost runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Metropost
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `METR-0519`
- Three roles: owner, lead, and floor
- Sample rows that name Metropost and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 619 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Metropost uses Farm Notification to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `METR-0519`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Metropost only.

## Books

### Farm Notification

Table `b0519_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Farm Notification record 1 · Elena Costa Metropost · Metropost · 301.00
- Farm Notification record 2 · Jonas Moreau Metropost · Metropost · 325.00
- Farm Notification record 3 · Ines Costa Metropost · Metropost · 349.00
- Farm Notification record 4 · Hugo Moreau Metropost · Metropost · 373.00

### Accounts · Farm Notification

Table `b0519_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Farm Notification party 1 · Greta Costa Metropost · Metropost · 312.00
- Farm Notification party 2 · Luca Moreau Metropost · Metropost · 336.00
- Farm Notification party 3 · Freya Costa Metropost · Metropost · 360.00
- Farm Notification party 4 · Mateo Moreau Metropost · Metropost · 384.00

### Money · Metropost

Table `b0519_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Farm Notification cash 1 · Clara Costa Metropost · Metropost · 323.00
- Farm Notification cash 2 · Soren Moreau Metropost · Metropost · 347.00
- Farm Notification cash 3 · Petra Costa Metropost · Metropost · 371.00
- Farm Notification cash 4 · Nolan Moreau Metropost · Metropost · 395.00

### Crew · London

Table `b0519_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Farm Notification crew 1 · Elena Costa Metropost · Metropost · 334.00
- Farm Notification crew 2 · Jonas Moreau Metropost · Metropost · 358.00
- Farm Notification crew 3 · Ines Costa Metropost · Metropost · 382.00
- Farm Notification crew 4 · Hugo Moreau Metropost · Metropost · 406.00

### Suppliers · Farm Notification

Table `b0519_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Farm Notification supply 1 · Greta Costa Metropost · Metropost · 345.00
- Farm Notification supply 2 · Luca Moreau Metropost · Metropost · 369.00
- Farm Notification supply 3 · Freya Costa Metropost · Metropost · 393.00
- Farm Notification supply 4 · Mateo Moreau Metropost · Metropost · 417.00

### Diary · Metropost

Table `b0519_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Farm Notification diary 1 · Clara Costa Metropost · Metropost · 356.00
- Farm Notification diary 2 · Soren Moreau Metropost · Metropost · 380.00
- Farm Notification diary 3 · Petra Costa Metropost · Metropost · 404.00
- Farm Notification diary 4 · Nolan Moreau Metropost · Metropost · 428.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Metropost Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Metropost | manager@farm-notification.test | password | Money, crew, and suppliers |
| Jonas Moreau Metropost | staff@farm-notification.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Notification**. The first sample already there is “Farm Notification record 1 · Elena Costa Metropost · Metropost”.
3. The lead checks **Money · Metropost** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Farm Notification**.
5. The day closes with a line on **Diary · Metropost**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Metropost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Metropost uses it for the desk assistant: draft a reply, summarize **Diary · Metropost**, or turn a agriculture note into a customer message in the language of United Kingdom.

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

Metropost uses it when a GBP document has to print in the script London actually uses. An invoice prefix `METR-0519`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Notification stay readable in the local script. A post, a knowledge article, or a record title from **Farm Notification** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Metropost in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in GBP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Kingdom and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

