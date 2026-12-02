# Stonedesk

For restaurant in Amsterdam, Stonedesk uses Waitlist Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Stonedesk](docs/screenshots/dashboard.svg)

Waitlist Manager is the restaurant desk Stonedesk runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Stonedesk
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `STON-0112`
- Three roles: owner, lead, and floor
- Sample rows that name Stonedesk and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 212 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Stonedesk uses Waitlist Manager to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `STON-0112`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Stonedesk only.

## Books

### Waitlist Manager

Table `b0112_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Waitlist Manager record 1 · Elena Novak Stonedesk · Stonedesk · 2168.00
- Waitlist Manager record 2 · Jonas Vogel Stonedesk · Stonedesk · 2192.00
- Waitlist Manager record 3 · Ines Novak Stonedesk · Stonedesk · 2216.00
- Waitlist Manager record 4 · Hugo Vogel Stonedesk · Stonedesk · 2240.00

### Accounts · Waitlist Manager

Table `b0112_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Owner** (`owner_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Waitlist Manager party 1 · Greta Novak Stonedesk · Stonedesk · 2179.00
- Waitlist Manager party 2 · Luca Vogel Stonedesk · Stonedesk · 2203.00
- Waitlist Manager party 3 · Freya Novak Stonedesk · Stonedesk · 2227.00
- Waitlist Manager party 4 · Mateo Vogel Stonedesk · Stonedesk · 2251.00

### Money · Stonedesk

Table `b0112_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Waitlist Manager cash 1 · Clara Novak Stonedesk · Stonedesk · 2190.00
- Waitlist Manager cash 2 · Soren Vogel Stonedesk · Stonedesk · 2214.00
- Waitlist Manager cash 3 · Petra Novak Stonedesk · Stonedesk · 2238.00
- Waitlist Manager cash 4 · Nolan Vogel Stonedesk · Stonedesk · 2262.00

### Crew · Amsterdam

Table `b0112_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Waitlist Manager crew 1 · Elena Novak Stonedesk · Stonedesk · 2201.00
- Waitlist Manager crew 2 · Jonas Vogel Stonedesk · Stonedesk · 2225.00
- Waitlist Manager crew 3 · Ines Novak Stonedesk · Stonedesk · 2249.00
- Waitlist Manager crew 4 · Hugo Vogel Stonedesk · Stonedesk · 2273.00

### Suppliers · Waitlist Manager

Table `b0112_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Waitlist Manager supply 1 · Greta Novak Stonedesk · Stonedesk · 2212.00
- Waitlist Manager supply 2 · Luca Vogel Stonedesk · Stonedesk · 2236.00
- Waitlist Manager supply 3 · Freya Novak Stonedesk · Stonedesk · 2260.00
- Waitlist Manager supply 4 · Mateo Vogel Stonedesk · Stonedesk · 2284.00

### Diary · Stonedesk

Table `b0112_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)

Sample rows already loaded:

- Waitlist Manager diary 1 · Clara Novak Stonedesk · Stonedesk · 2223.00
- Waitlist Manager diary 2 · Soren Vogel Stonedesk · Stonedesk · 2247.00
- Waitlist Manager diary 3 · Petra Novak Stonedesk · Stonedesk · 2271.00
- Waitlist Manager diary 4 · Nolan Vogel Stonedesk · Stonedesk · 2295.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Stonedesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Stonedesk | manager@waitlist-manager.test | password | Money, crew, and suppliers |
| Jonas Vogel Stonedesk | staff@waitlist-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Waitlist Manager**. The first sample already there is “Waitlist Manager record 1 · Elena Novak Stonedesk · Stonedesk”.
3. The lead checks **Money · Stonedesk** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Waitlist Manager**.
5. The day closes with a line on **Diary · Stonedesk**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Stonedesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Stonedesk uses it for the desk assistant: draft a reply, summarize **Diary · Stonedesk**, or turn a restaurant note into a customer message in the language of Netherlands.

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

Stonedesk uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `STON-0112`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Waitlist Manager stay readable in the local script. A post, a knowledge article, or a record title from **Waitlist Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Stonedesk in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

