# Keelline

Keelline's Audit Log Transport is the transport record: a customer, a job, a price, and the person who did the work.

![Dashboard of Keelline](docs/screenshots/dashboard.svg)

Audit Log Transport is the transport desk Keelline runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keelline
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0487`
- Three roles: owner, lead, and floor
- Sample rows that name Keelline and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 587 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keelline uses Audit Log Transport to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0487`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keelline only.

## Books

### Audit Log Transport

Table `b0487_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Opened** (`opened_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Audit Log Transport record 1 · Omar Rahal Keelline · Keelline · 4493.00
- Audit Log Transport record 2 · Layla Farouk Keelline · Keelline · 4517.00
- Audit Log Transport record 3 · Hassan Rahal Keelline · Keelline · 4541.00
- Audit Log Transport record 4 · Yara Farouk Keelline · Keelline · 4565.00

### Accounts · Audit Log Transport

Table `b0487_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Audit Log Transport party 1 · Karim Rahal Keelline · Keelline · 4504.00
- Audit Log Transport party 2 · Hiba Farouk Keelline · Keelline · 4528.00
- Audit Log Transport party 3 · Samir Rahal Keelline · Keelline · 4552.00
- Audit Log Transport party 4 · Dina Farouk Keelline · Keelline · 4576.00

### Money · Keelline

Table `b0487_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Audit Log Transport cash 1 · Rashid Rahal Keelline · Keelline · 4515.00
- Audit Log Transport cash 2 · Salma Farouk Keelline · Keelline · 4539.00
- Audit Log Transport cash 3 · Farid Rahal Keelline · Keelline · 4563.00
- Audit Log Transport cash 4 · Amira Farouk Keelline · Keelline · 4587.00

### Crew · Doha

Table `b0487_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Audit Log Transport crew 1 · Omar Rahal Keelline · Keelline · 4526.00
- Audit Log Transport crew 2 · Layla Farouk Keelline · Keelline · 4550.00
- Audit Log Transport crew 3 · Hassan Rahal Keelline · Keelline · 4574.00
- Audit Log Transport crew 4 · Yara Farouk Keelline · Keelline · 4598.00

### Suppliers · Audit Log Transport

Table `b0487_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Audit Log Transport supply 1 · Karim Rahal Keelline · Keelline · 4537.00
- Audit Log Transport supply 2 · Hiba Farouk Keelline · Keelline · 4561.00
- Audit Log Transport supply 3 · Samir Rahal Keelline · Keelline · 4585.00
- Audit Log Transport supply 4 · Dina Farouk Keelline · Keelline · 4609.00

### Diary · Keelline

Table `b0487_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Audit Log Transport diary 1 · Rashid Rahal Keelline · Keelline · 4548.00
- Audit Log Transport diary 2 · Salma Farouk Keelline · Keelline · 4572.00
- Audit Log Transport diary 3 · Farid Rahal Keelline · Keelline · 4596.00
- Audit Log Transport diary 4 · Amira Farouk Keelline · Keelline · 4620.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keelline Owner | admin@example.com | password | Every book, settings, and users |
| Omar Rahal Keelline | manager@audit-log-transport.test | password | Money, crew, and suppliers |
| Layla Farouk Keelline | staff@audit-log-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Audit Log Transport**. The first sample already there is “Audit Log Transport record 1 · Omar Rahal Keelline · Keelline”.
3. The lead checks **Money · Keelline** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Audit Log Transport**.
5. The day closes with a line on **Diary · Keelline**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keelline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keelline uses it for the desk assistant: draft a reply, summarize **Diary · Keelline**, or turn a transport note into a customer message in the language of Qatar.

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

Keelline uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `KEEL-0487`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Audit Log Transport stay readable in the local script. A post, a knowledge article, or a record title from **Audit Log Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keelline in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

