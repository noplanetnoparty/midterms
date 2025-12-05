# 2024 Election Tracker

A comprehensive web application for tracking 2024 U.S. election candidates with real-time news aggregation and interactive geographic visualization.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel)
![Vue.js](https://img.shields.io/badge/Vue.js-3-4FC08D?style=flat-square&logo=vue.js)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-4-38B2AC?style=flat-square&logo=tailwind-css)

## Features

### 🗳️ Candidate Tracking
- **36 real 2024 candidates** from Senate and House races
- Search and filter by name, state, party, and office
- Detailed candidate profiles with party affiliation and incumbency status
- District-level tracking for House races

### 📰 News Aggregation
- **3,300+ articles** automatically aggregated from multiple sources
- Google News RSS feeds
- Reddit political discussions (r/politics, r/conservative, etc.)
- Real-time article fetching with scheduled updates
- Article filtering by date and source

### 🗺️ Interactive Map
- **Leaflet.js-powered** U.S. map with real geographic data
- Click states to filter candidates
- Zoom into states to view county boundaries
- Real GeoJSON county data from U.S. Census Bureau
- Hover effects and interactive county selection

### 👨‍💼 Admin Dashboard
- One-click data synchronization
- FEC candidate data import
- Article aggregation controls
- System statistics and analytics
- Recent activity monitoring

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Vue 3 + Inertia.js
- **Styling:** Tailwind CSS 4
- **Database:** SQLite
- **Maps:** Leaflet.js with GeoJSON
- **Authentication:** Laravel Breeze
- **Build Tool:** Vite

## Quick Start

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 20+ & npm
- SQLite

### Installation

1. **Clone the repository:**
   ```bash
   git clone <your-repo-url>
   cd midterms
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database:**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

5. **Seed data:**
   ```bash
   php artisan db:seed --class=StateSeeder
   php artisan db:seed --class=Real2024CandidatesSeeder
   ```

6. **Fetch articles (optional):**
   ```bash
   php artisan articles:fetch
   ```

7. **Build assets and start server:**
   ```bash
   npm run build
   composer dev
   ```

8. **Visit:** http://localhost:8000

## Development

### Start development server:
```bash
# Terminal 1: Laravel server
composer dev

# Terminal 2: Vite dev server
npm run dev
```

### Available Commands:

```bash
# Sync FEC candidate data
php artisan fec:sync

# Fetch articles for all candidates
php artisan articles:fetch

# Seed states
php artisan db:seed --class=StateSeeder

# Seed 2024 candidates
php artisan db:seed --class=Real2024CandidatesSeeder
```

## Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) for detailed deployment instructions.

### Quick Deploy to Railway:

1. Push to GitHub
2. Sign up at [railway.app](https://railway.app)
3. Deploy from GitHub
4. Set environment variables
5. Done! 🚀

## Project Structure

```
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Http/Controllers/      # Controllers
│   ├── Models/                # Eloquent models
│   └── Services/              # Business logic
│       ├── ArticleAggregator.php
│       ├── FecDataImporter.php
│       └── ArticleSources/
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Data seeders
├── resources/
│   ├── js/
│   │   ├── Components/        # Vue components
│   │   ├── Layouts/           # Page layouts
│   │   └── Pages/             # Inertia pages
│   └── css/                   # Stylesheets
├── routes/
│   ├── web.php                # Web routes
│   └── auth.php               # Auth routes
└── CLAUDE.md                  # Development guide
```

## Data Sources

- **FEC (Federal Election Commission):** Candidate financial data
- **Google News RSS:** News articles
- **Reddit RSS:** Political discussions
- **U.S. Census Bureau:** Geographic boundaries (GeoJSON)

## Scheduled Tasks

The application runs automated tasks:

- **Hourly:** Article fetching (`articles:fetch`)
- **Daily:** FEC data sync (`fec:sync`)

Set up in production with:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Real 2024 Data

The app includes **real candidates** from the 2024 elections:

### Senate Races (10 states)
- California: Adam Schiff (D) vs Steve Garvey (R)
- Texas: Ted Cruz (R) vs Colin Allred (D)
- Arizona: Ruben Gallego (D) vs Kari Lake (R)
- Pennsylvania: Bob Casey (D) vs Dave McCormick (R)
- And more...

### House Races (15 districts)
- CA-11: Nancy Pelosi (D)
- NY-14: Alexandria Ocasio-Cortez (D)
- FL-1: Matt Gaetz (R)
- GA-14: Marjorie Taylor Greene (R)
- And more...

## Contributing

This is an educational project. Feel free to fork and modify!

## License

Open source - use as you wish!

## Credits

Built with Laravel, Vue, and modern web technologies.
