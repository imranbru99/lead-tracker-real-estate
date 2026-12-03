# Brighttable

Taipei is where Brighttable put Lead Tracker Real Estate. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Brighttable](docs/screenshots/dashboard.svg)

Lead Tracker Real Estate is the real estate desk Brighttable runs in Taipei, Taiwan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TWD. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brighttable
- Admin at `/admin` with a dashboard that counts every book in TWD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0406`
- Three roles: owner, lead, and floor
- Sample rows that name Brighttable and are not the rows of another app
- Chat on the public site
- Taiwan profile: TWD, VAT 5%, timezone Asia/Taipei, locale zh_TW, address 506 Zhongxiao East Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brighttable uses Lead Tracker Real Estate to keep the day's work in Taipei: the main record, the people who pay, the money in TWD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0406`

This copy is seeded for Taiwan (TWD, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brighttable only.

## Books

### Lead Tracker Real Estate

Table `b0406_record`.

- **Property** (`property_code`, string)
- **Address** (`address_line`, string)
- **Agent** (`agent_name`, string)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Lead Tracker Real Estate record 1 · Hana Suzuki Brighttable · Brighttable · 2954.00
- Lead Tracker Real Estate record 2 · Kenji Sato Brighttable · Brighttable · 2978.00
- Lead Tracker Real Estate record 3 · Mei Suzuki Brighttable · Brighttable · 3002.00
- Lead Tracker Real Estate record 4 · Sora Sato Brighttable · Brighttable · 3026.00

### Accounts · Lead Tracker Real Estate

Table `b0406_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Lead Tracker Real Estate party 1 · Minh Suzuki Brighttable · Brighttable · 2965.00
- Lead Tracker Real Estate party 2 · Aya Sato Brighttable · Brighttable · 2989.00
- Lead Tracker Real Estate party 3 · Wei Suzuki Brighttable · Brighttable · 3013.00
- Lead Tracker Real Estate party 4 · Haruto Sato Brighttable · Brighttable · 3037.00

### Money · Brighttable

Table `b0406_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Lead Tracker Real Estate cash 1 · Linh Suzuki Brighttable · Brighttable · 2976.00
- Lead Tracker Real Estate cash 2 · Jiwoo Sato Brighttable · Brighttable · 3000.00
- Lead Tracker Real Estate cash 3 · An Suzuki Brighttable · Brighttable · 3024.00
- Lead Tracker Real Estate cash 4 · Riku Sato Brighttable · Brighttable · 3048.00

### Crew · Taipei

Table `b0406_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Lead Tracker Real Estate crew 1 · Hana Suzuki Brighttable · Brighttable · 2987.00
- Lead Tracker Real Estate crew 2 · Kenji Sato Brighttable · Brighttable · 3011.00
- Lead Tracker Real Estate crew 3 · Mei Suzuki Brighttable · Brighttable · 3035.00
- Lead Tracker Real Estate crew 4 · Sora Sato Brighttable · Brighttable · 3059.00

### Suppliers · Lead Tracker Real Estate

Table `b0406_supply`.

- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Lead Tracker Real Estate supply 1 · Minh Suzuki Brighttable · Brighttable · 2998.00
- Lead Tracker Real Estate supply 2 · Aya Sato Brighttable · Brighttable · 3022.00
- Lead Tracker Real Estate supply 3 · Wei Suzuki Brighttable · Brighttable · 3046.00
- Lead Tracker Real Estate supply 4 · Haruto Sato Brighttable · Brighttable · 3070.00

### Diary · Brighttable

Table `b0406_diary`.

- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Lead Tracker Real Estate diary 1 · Linh Suzuki Brighttable · Brighttable · 3009.00
- Lead Tracker Real Estate diary 2 · Jiwoo Sato Brighttable · Brighttable · 3033.00
- Lead Tracker Real Estate diary 3 · An Suzuki Brighttable · Brighttable · 3057.00
- Lead Tracker Real Estate diary 4 · Riku Sato Brighttable · Brighttable · 3081.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brighttable Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Brighttable | manager@lead-tracker-real-estate.test | password | Money, crew, and suppliers |
| Kenji Sato Brighttable | staff@lead-tracker-real-estate.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Lead Tracker Real Estate**. The first sample already there is “Lead Tracker Real Estate record 1 · Hana Suzuki Brighttable · Brighttable”.
3. The lead checks **Money · Brighttable** and marks what was paid.
4. Crew changes go on **Crew · Taipei**. Supplier changes go on **Suppliers · Lead Tracker Real Estate**.
5. The day closes with a line on **Diary · Brighttable**.
6. Settings is where the owner changes the logo, the Taiwan tax, or the TWD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brighttable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brighttable uses it for the desk assistant: draft a reply, summarize **Diary · Brighttable**, or turn a real estate note into a customer message in the language of Taiwan.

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

Brighttable uses it when a TWD document has to print in the script Taipei actually uses. An invoice prefix `BRIG-0406`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Lead Tracker Real Estate stay readable in the local script. A post, a knowledge article, or a record title from **Lead Tracker Real Estate** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brighttable in Taipei
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in TWD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Taiwan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

