# Revoic AI – bulk Amazon listings with the OpenAI API

[![CI](https://github.com/maxcena2015/revoicai/actions/workflows/ci.yml/badge.svg)](https://github.com/maxcena2015/revoicai/actions/workflows/ci.yml)

A Laravel + Vue (Inertia) SaaS that turns product data from an Excel file or a form into ready-to-publish Amazon listings. GPT-4 writes them, and admin-defined field rules check them.

Built for Revoic AI (2023–2024).

## What it does

- **Bulk generation from Excel.** Upload a spreadsheet, map its columns to the prompt's placeholders, start the job. Each row becomes one listing, generated in a queued batch with live progress.
- **Single product input.** The same pipeline with a form instead of a file.
- **Prompts with placeholders.** Teams write their own prompts (`{Product name*}`, `{Features}`, `~language~`) in English or German; required placeholders are validated against every input row.
- **Output formats defined by an admin.** Fields such as title, bullet points, description and search terms; each field has formatting rules: strip HTML, split into an array, byte limits, no commas, no stop words, no duplicates, trim characters, apply a blacklist.
- **Team-level overrides.** Prefix/suffix and byte limits per field, competitor-brand blacklists that are removed from the generated text.
- **Review workflow.** Listing statuses (draft / finalized / error), "needs improvement" when a field is outside its byte range, assignment to team members, inline editing, and regeneration of a single field with AI (1 credit).
- **Export and publishing.** Excel export of selected listings; patching listings on Amazon through the Selling Partner API (seller and vendor accounts connected with OAuth).
- **Credits.** One credit per listing, withdrawn up front for the job and returned for items that fail; unlimited plan; manual top-ups by admins.
- **Free listing on the landing page.** Guests get a listing by email; per-day and total limits per email and IP, disposable-email and blacklist checks.
- **Admin panel.** Users (with impersonation), prompts, output formats, a ChatGPT playground that shows the raw request, the raw answer and the parsed result, team credits, free-listing log, know-how articles, Amazon marketplaces.
- Teams, roles and 2FA (Jetstream), English and German UI.

## Architecture

Domain code lives in `app/Domain/<Module>`, and every module has the same layers: `Model`, `Service` (business logic and validation), `Repository` (queries for lists and filters), and `Facade` (static access to the service and repository singletons registered in `DomainServiceProvider`). Controllers stay thin and pass the request to a service.

| Module | Responsibility |
| --- | --- |
| `Job` | jobs, job items, prompts, output formats and fields, listings, Excel import/export, field formatting |
| `Integration` | OpenAI (`ChatGPT` service), Amazon SP-API (`AmazonClient`, OAuth credentials, marketplaces), demo stand-ins |
| `Queue` | queued jobs (`GetJobItemListing`, `GetFreeListing`) and the extended `job_batches` model |
| `User` | users, teams, memberships, team credits |
| `FreeListing` | the guest "free listing" flow with limits and email delivery |
| `BlacklistEmail` | emails blocked from free listings |
| `KnowHow` | blog / knowledge-base posts and categories |
| `Setting` | key–value settings editable in the admin |

### Listing generation flow

```mermaid
flowchart TD
    A[Excel upload<br/>ExcelImport] --> C
    B[Single input form] --> C
    C["JobService::create<br/>Job + JobPrompt copy + one JobItem per row<br/>validation: placeholders, credits"] --> D
    D["JobService::run<br/>withdraw credits, Bus::batch()"] --> E[["GetJobItemListing<br/>(one queued job per item, retries with backoff)"]]
    E --> F["JobItemService::processChatGPT<br/>build messages + function schema from output fields"]
    F --> G[(OpenAI Chat Completions<br/>forced function call)]
    G --> H["store token usage on the item"]
    H --> I["ChatGPT::parseResult<br/>find each field in the JSON answer"]
    I --> J["OutputFieldService::formatJobListingData<br/>field rules, team overrides, blacklist"]
    J --> K[(JobListing<br/>draft / error / needs improvement)]
    K --> L[Excel export]
    K --> M[Amazon SP-API<br/>Listings API patch]
    D -. "batch finally" .-> N[return credits for failed items]
```

## AI integration

- **The response schema is built at run time.** An admin marks output fields as "for ChatGPT" and gives each a type, description and "required" flag. `JobItemService` turns these fields into the JSON schema of a function (`save_listing_fields`) and forces the model to call it, so the answer is a JSON object with exactly the configured keys. A prompt can also ask for only some of the fields (`output_fields_in_response`).
- **Tolerant parsing.** `ChatGPT::parseResult` finds each field in the answer even if the model nests it, changes the case of the key or names it slightly differently (`product_title` → `title`). It reads function-call arguments as well as plain JSON content, so answers stored before the function-call setup still parse.
- **Post-processing instead of trusting the model.** Byte limits (Amazon counts bytes, not characters), HTML stripping, splitting bullet points into arrays, stop words, duplicates and competitor brands are enforced in code after generation. Listings outside the configured byte range are flagged as "needs improvement" for a human to review.
- **Usage accounting.** Prompt, completion and total tokens are stored for every job item (and summed for the three-step free-listing chain).
- **Cost.** Token cost per listing was reduced by about 50%.
- **Failures.** Rate limits, timeouts and OpenAI server errors are retried with backoff (20 s / 60 s / 180 s); other errors fail the item at once. Processing an item is idempotent: a retried item that already has a listing is skipped, and the listing is created in the same transaction that marks the item successful.

## Stack

PHP 8.1, Laravel 10, Jetstream 3 (teams, 2FA), Inertia 1 + Vue 3, Tailwind CSS, Vite · MySQL 8 · queues with job batching · openai-php/laravel 0.6 (GPT-4) · jlevers/selling-partner-api 5 (Amazon SP-API) · maatwebsite/excel · Telescope · PHPUnit 10, Pint, GitHub Actions.

## Quick start (Docker / Laravel Sail, demo mode)

Demo mode (`REVOIC_AI_FAKE=true`, the default in `.env.example`) needs no API keys: OpenAI is replaced with prepared answers built from the product data in the prompt, and Amazon SP-API calls are disabled.

```bash
git clone https://github.com/maxcena2015/revoicai.git && cd revoicai
cp .env.example .env

# Install PHP dependencies without a local PHP
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
    laravelsail/php81-composer:latest composer install --ignore-platform-reqs

./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

Open http://localhost and log in as **demo@example.com / password**. The demo account is also an admin (`/admin`) and owns a team with credits, an Amazon output format, a prompt, a competitor blacklist and a finished job with three listings. The seeder ran that job through the normal pipeline with demo answers. Mail goes to Mailpit at http://localhost:8025.

To use the real API, set `REVOIC_AI_FAKE=false` and `OPENAI_API_KEY` (optionally `OPENAI_MODEL`, `OPENAI_TEMPERATURE`). Amazon needs an SP-API application (`SELLING_PARTNER_*`).

Ports already in use? Set `APP_PORT`, `FORWARD_DB_PORT`, `FORWARD_MAILPIT_DASHBOARD_PORT` in `.env`.

## Tests

```bash
./vendor/bin/sail artisan test      # or: php artisan test (PHP 8.1/8.2)
./vendor/bin/pint --test
```

The tests use SQLite in memory and `OpenAI::fake()`; nothing calls external services. Besides the Jetstream tests they cover:

- `ChatGPTResultParsingTest`: finding the JSON in the answer (content and function call, missing finish reason, truncated/broken JSON) and mapping it to fields (nested, case-insensitive, partial keys, team overrides).
- `OutputFieldFormattingTest`: every field rule.
- `CreditsAndLimitsTest`: credit checks and withdrawal, free-listing limits.
- `JobItemProcessingTest`: one item end to end with a faked OpenAI response, the request schema, idempotent re-runs, retries, credit refunds for a whole job.
- `DemoModeTest` (the demo seeder runs the real pipeline), `AdminChatGPTPlaygroundTest`, `ListingAssignmentTest`, `AmazonClientRedactTest`.

## What I'd do differently now

- **Move away from static facades.** Every domain service and repository is registered as a singleton under a string key and reached through its own facade (`JobService::create()`, `ChatGPT::body()`, `OutputFieldService::formatJobListingData()`), about 40 facades in total. It reads nicely, but dependencies are hidden: a class can call any service from anywhere, nothing in its constructor shows what it relies on, and IDEs and static analysis see only `__callStatic`. Today I'd inject services through constructors, typed against small interfaces where a second implementation is realistic (OpenAI, Amazon SP-API), and let the container resolve them. Tests would then pass fakes in directly instead of swapping facade roots, and the coupling between modules would be visible in the code.
