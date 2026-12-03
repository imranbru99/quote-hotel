# Grovemill

Grovemill's Quote Hotel is the hospitality record: a customer, a job, a price, and the person who did the work.

![Dashboard of Grovemill](docs/screenshots/dashboard.svg)

Quote Hotel is the hospitality desk Grovemill runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Grovemill
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0583`
- Three roles: owner, lead, and floor
- Sample rows that name Grovemill and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 683 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Grovemill uses Quote Hotel to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0583`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Grovemill only.

## Books

### Quote Hotel

Table `b0583_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Arrive** (`arrive_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Quote Hotel record 1 · Amara Diallo Grovemill · Grovemill · 1517.00
- Quote Hotel record 2 · Chika Bello Grovemill · Grovemill · 1541.00
- Quote Hotel record 3 · Kwame Diallo Grovemill · Grovemill · 1565.00
- Quote Hotel record 4 · Amina Bello Grovemill · Grovemill · 1589.00

### Accounts · Quote Hotel

Table `b0583_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Channel** (`channel_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Quote Hotel party 1 · Jelani Diallo Grovemill · Grovemill · 1528.00
- Quote Hotel party 2 · Zuri Bello Grovemill · Grovemill · 1552.00
- Quote Hotel party 3 · Kofi Diallo Grovemill · Grovemill · 1576.00
- Quote Hotel party 4 · Ayo Bello Grovemill · Grovemill · 1600.00

### Money · Grovemill

Table `b0583_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Quote Hotel cash 1 · Imani Diallo Grovemill · Grovemill · 1539.00
- Quote Hotel cash 2 · Thabo Bello Grovemill · Grovemill · 1563.00
- Quote Hotel cash 3 · Nia Diallo Grovemill · Grovemill · 1587.00
- Quote Hotel cash 4 · Sefu Bello Grovemill · Grovemill · 1611.00

### Crew · Lagos

Table `b0583_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Quote Hotel crew 1 · Amara Diallo Grovemill · Grovemill · 1550.00
- Quote Hotel crew 2 · Chika Bello Grovemill · Grovemill · 1574.00
- Quote Hotel crew 3 · Kwame Diallo Grovemill · Grovemill · 1598.00
- Quote Hotel crew 4 · Amina Bello Grovemill · Grovemill · 1622.00

### Suppliers · Quote Hotel

Table `b0583_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Quote Hotel supply 1 · Jelani Diallo Grovemill · Grovemill · 1561.00
- Quote Hotel supply 2 · Zuri Bello Grovemill · Grovemill · 1585.00
- Quote Hotel supply 3 · Kofi Diallo Grovemill · Grovemill · 1609.00
- Quote Hotel supply 4 · Ayo Bello Grovemill · Grovemill · 1633.00

### Diary · Grovemill

Table `b0583_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)

Sample rows already loaded:

- Quote Hotel diary 1 · Imani Diallo Grovemill · Grovemill · 1572.00
- Quote Hotel diary 2 · Thabo Bello Grovemill · Grovemill · 1596.00
- Quote Hotel diary 3 · Nia Diallo Grovemill · Grovemill · 1620.00
- Quote Hotel diary 4 · Sefu Bello Grovemill · Grovemill · 1644.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Grovemill Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Grovemill | manager@quote-hotel.test | password | Money, crew, and suppliers |
| Chika Bello Grovemill | staff@quote-hotel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quote Hotel**. The first sample already there is “Quote Hotel record 1 · Amara Diallo Grovemill · Grovemill”.
3. The lead checks **Money · Grovemill** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Quote Hotel**.
5. The day closes with a line on **Diary · Grovemill**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Grovemill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Grovemill uses it for the desk assistant: draft a reply, summarize **Diary · Grovemill**, or turn a hospitality note into a customer message in the language of Nigeria.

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

Grovemill uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `GROV-0583`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quote Hotel stay readable in the local script. A post, a knowledge article, or a record title from **Quote Hotel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Grovemill in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

