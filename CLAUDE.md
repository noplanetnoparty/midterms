# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 application using Inertia.js with Vue 3 for building a political candidate news aggregation system. The application tracks candidates and their associated news articles.

## Core Data Models

The application uses a relational structure for elections and candidates:

- **State**: All 50 US states + DC with FIPS codes
- **County**: Counties within states (for local elections)
- **Office**: Political offices (U.S. House, U.S. Senate, Governor, State Senate, etc.)
- **Election**: Specific elections for an office (e.g., "2026 California U.S. Senate General Election")
- **Candidate**: Candidates running in elections, linked to FEC data
- **Article**: News articles and social media posts about candidates

**Key Relationships**:
- State → Counties (one-to-many)
- Office + State + District + Year → Election (one election per office/location/year)
- Election → Candidates (one-to-many)
- Candidate → Articles (one-to-many)

## Development Commands

### Initial Setup
```bash
composer setup
```
This runs the full setup process: installs dependencies, creates `.env`, generates app key, runs migrations, and builds frontend assets.

### Development Server
```bash
composer dev
```
This starts all development services concurrently:
- PHP development server on port 8000
- Queue worker
- Laravel Pail (logs viewer)
- Vite dev server with HMR

Alternatively, run services separately:
```bash
php artisan serve          # Start Laravel dev server
npm run dev                # Start Vite dev server only
```

### Database Operations
```bash
php artisan migrate                        # Run pending migrations
php artisan migrate:fresh                  # Drop all tables and re-run migrations
php artisan migrate:fresh --seed           # Fresh migration + seed database
php artisan db:seed                        # Run seeders
php artisan db:seed --class=StateSeeder    # Seed all 50 states + DC
```

### Data Integration
```bash
# FEC Data
php artisan fec:sync                       # Sync candidates from FEC (current cycle)
php artisan fec:sync --cycle=2026          # Sync for specific election cycle

# Article Aggregation
php artisan articles:fetch                 # Fetch articles for all candidates
php artisan articles:fetch --candidate=1   # Fetch for specific candidate ID

# Scheduled Tasks (runs both commands automatically)
php artisan schedule:work                  # Run scheduler (development)
```

### Testing
```bash
composer test           # Run full test suite (clears config first)
php artisan test        # Run PHPUnit tests directly
```

### Code Quality
```bash
./vendor/bin/pint       # Run Laravel Pint code formatter
```

### Frontend Build
```bash
npm run build           # Production build via Vite
npm run dev             # Development build with HMR
```

## Architecture

### Backend Stack
- **Laravel 12** (PHP 8.2+)
- **Inertia.js** for bridging Laravel and Vue without building an API
- **Laravel Sanctum** for authentication
- **Ziggy** for using Laravel named routes in JavaScript

### Frontend Stack
- **Vue 3** with Composition API
- **Vite** for asset bundling with HMR
- **Tailwind CSS 4** with forms plugin
- **Inertia.js Vue 3 adapter**

### Authentication
Laravel Breeze is installed, providing:
- Registration, login, password reset flows
- Email verification
- Profile management
- Auth controllers in `app/Http/Controllers/Auth/`
- Vue components in `resources/js/Pages/Auth/`
- Auth routes in `routes/auth.php`

### Frontend Structure
- **Pages**: `resources/js/Pages/` - Full page components rendered by Inertia
- **Components**: `resources/js/Components/` - Reusable Vue components
- **Layouts**: `resources/js/Layouts/` - Layout wrappers (AuthenticatedLayout, GuestLayout)
- **Entry Point**: `resources/js/app.js` - Inertia app setup with Ziggy integration

### Middleware Stack
The Inertia middleware (`HandleInertiaRequests`) is registered globally in `bootstrap/app.php`, along with asset preloading middleware.

### Database Schema Details

**Elections Table**:
- Links Office + State + County + District + Year
- Tracks election dates, types (primary/general/special), and filing deadlines
- `is_active` flag for filtering current elections

**Candidates Table**:
- Belongs to an Election
- Stores FEC ID, Vote Smart ID, Wikidata QID for external data linking
- Tracks party, incumbent status, contact info, bio
- `raw_data` JSON column for storing full API responses

**Articles Table**:
- Belongs to a Candidate (nullable - articles can exist without candidates)
- `source_type` field distinguishes news vs social_media
- Unique constraint on `url` to prevent duplicates
- Composite indexes on `(candidate_id, published_at)` and `(source_type, published_at)`

### Data Integration Architecture

**FEC Data Import** (`app/Services/FecDataImporter.php`):
- Downloads bulk candidate files from FEC (no rate limits)
- Parses pipe-delimited text files
- Auto-creates Elections, Offices, and Candidates
- Runs daily at 3am via scheduler
- Uses `updateOrCreate` to handle both new and updated candidates

**Article Aggregation** (`app/Services/ArticleAggregator.php`):
- Fetches from multiple sources via source classes implementing `ArticleSourceInterface`
- **Google News RSS** - Free, no API key needed
- **Reddit RSS** - Searches political subreddits
- **NewsAPI.org** - Optional (requires `NEWSAPI_KEY` in `.env`)
- Runs hourly via scheduler
- Deduplicates by URL automatically

### Automated Scheduling

The application uses Laravel's task scheduler (`bootstrap/app.php`):
- **Hourly**: `articles:fetch` - Fetches new articles from all sources
- **Daily at 3am**: `fec:sync` - Syncs latest candidate data from FEC

To run the scheduler in development:
```bash
php artisan schedule:work
```

In production, add this cron entry:
```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### Environment Configuration

Required `.env` variables:
```
APP_NAME="Election Tracker"
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

Optional API keys:
```
NEWSAPI_KEY=your_newsapi_key_here    # For NewsAPI.org integration (100 req/day free)
```

## Running Specific Tests

Run a specific test file:
```bash
php artisan test tests/Feature/Auth/AuthenticationTest.php
```

Run a specific test method:
```bash
php artisan test --filter test_users_can_authenticate
```

## User Interface

### Public Pages
- **Candidates List** (`/candidates`) - Browse and search all candidates
  - Interactive US map for state selection
  - Search by name, filter by state/party/office
  - Pagination with 20 candidates per page
  - Displays candidate info, office, state, district, party

- **Candidate Detail** (`/candidates/{id}`) - Individual candidate page
  - Full candidate profile information
  - News coverage statistics
  - Article feed (latest 50 articles)
  - Social media links (website, Twitter, Facebook)

### Admin Dashboard
Access: `/admin` (requires authentication)

Features:
- **Overview Statistics**: Total candidates, articles, elections, recent activity
- **Data Sync Controls**: One-click buttons to:
  - Sync FEC candidate data (choose cycle: 2024, 2026, or current)
  - Fetch articles for all candidates
  - Seed states table
- **Charts & Analytics**:
  - Articles by source type (news vs social media)
  - Candidates by party distribution
- **Recent Activity**: Latest candidates and articles added

## Common Patterns

### Creating Inertia Responses
```php
use Inertia\Inertia;

return Inertia::render('PageName', [
    'propName' => $value,
]);
```

### Using Named Routes in Vue (via Ziggy)
```javascript
import { router } from '@inertiajs/vue3';

router.visit(route('route.name'));
```

### Running Admin Sync Operations
From admin dashboard (`/admin`), you can:
- Click "Sync FEC Data" to import/update candidates
- Click "Fetch Articles" to get latest news (runs for all candidates)
- Click "Seed States" to populate all 50 states + DC

### Model Factories
Factories exist for Article and Candidate in `database/factories/` - use these for seeding and testing.
