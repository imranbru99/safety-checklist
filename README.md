# Drifthouse

Safety Checklist at Drifthouse is how a Bangkok plant opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Drifthouse](docs/screenshots/dashboard.svg)

Safety Checklist is the manufacturing desk Drifthouse runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Drifthouse
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0180`
- Three roles: owner, lead, and floor
- Sample rows that name Drifthouse and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 280 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Drifthouse uses Safety Checklist to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0180`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Drifthouse only.

## Books

### Safety Checklist

Table `b0180_record`.

- **Checklist** (`checklist_name`, string)
- **Site** (`site_name`, string)
- **Checked at** (`checked_at`, datetime)
- **Machine** (`machine_code`, string)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Safety Checklist record 1 · Hana Pham Drifthouse · Drifthouse · 3460.00
- Safety Checklist record 2 · Kenji Tan Drifthouse · Drifthouse · 3484.00
- Safety Checklist record 3 · Mei Pham Drifthouse · Drifthouse · 3508.00
- Safety Checklist record 4 · Sora Tan Drifthouse · Drifthouse · 3532.00

### Accounts · Safety Checklist

Table `b0180_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Safety Checklist party 1 · Minh Pham Drifthouse · Drifthouse · 3471.00
- Safety Checklist party 2 · Aya Tan Drifthouse · Drifthouse · 3495.00
- Safety Checklist party 3 · Wei Pham Drifthouse · Drifthouse · 3519.00
- Safety Checklist party 4 · Haruto Tan Drifthouse · Drifthouse · 3543.00

### Money · Drifthouse

Table `b0180_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Safety Checklist cash 1 · Linh Pham Drifthouse · Drifthouse · 3482.00
- Safety Checklist cash 2 · Jiwoo Tan Drifthouse · Drifthouse · 3506.00
- Safety Checklist cash 3 · An Pham Drifthouse · Drifthouse · 3530.00
- Safety Checklist cash 4 · Riku Tan Drifthouse · Drifthouse · 3554.00

### Crew · Bangkok

Table `b0180_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Safety Checklist crew 1 · Hana Pham Drifthouse · Drifthouse · 3493.00
- Safety Checklist crew 2 · Kenji Tan Drifthouse · Drifthouse · 3517.00
- Safety Checklist crew 3 · Mei Pham Drifthouse · Drifthouse · 3541.00
- Safety Checklist crew 4 · Sora Tan Drifthouse · Drifthouse · 3565.00

### Suppliers · Safety Checklist

Table `b0180_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Safety Checklist supply 1 · Minh Pham Drifthouse · Drifthouse · 3504.00
- Safety Checklist supply 2 · Aya Tan Drifthouse · Drifthouse · 3528.00
- Safety Checklist supply 3 · Wei Pham Drifthouse · Drifthouse · 3552.00
- Safety Checklist supply 4 · Haruto Tan Drifthouse · Drifthouse · 3576.00

### Diary · Drifthouse

Table `b0180_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Safety Checklist diary 1 · Linh Pham Drifthouse · Drifthouse · 3515.00
- Safety Checklist diary 2 · Jiwoo Tan Drifthouse · Drifthouse · 3539.00
- Safety Checklist diary 3 · An Pham Drifthouse · Drifthouse · 3563.00
- Safety Checklist diary 4 · Riku Tan Drifthouse · Drifthouse · 3587.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Drifthouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Drifthouse | manager@safety-checklist.test | password | Money, crew, and suppliers |
| Kenji Tan Drifthouse | staff@safety-checklist.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Safety Checklist**. The first sample already there is “Safety Checklist record 1 · Hana Pham Drifthouse · Drifthouse”.
3. The lead checks **Money · Drifthouse** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Safety Checklist**.
5. The day closes with a line on **Diary · Drifthouse**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Drifthouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Drifthouse uses it for the desk assistant: draft a reply, summarize **Diary · Drifthouse**, or turn a manufacturing note into a customer message in the language of Thailand.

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

Drifthouse uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `DRIF-0180`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Safety Checklist stay readable in the local script. A post, a knowledge article, or a record title from **Safety Checklist** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Drifthouse in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

