# Deployment Guide

## Deploy to Railway (Recommended - Free)

Railway offers $5 free credit per month, which is enough for small projects.

### Steps:

1. **Push your code to GitHub:**
   ```bash
   git add .
   git commit -m "Prepare for Railway deployment"
   git push
   ```

2. **Sign up for Railway:**
   - Go to [railway.app](https://railway.app)
   - Sign up with your GitHub account

3. **Deploy from GitHub:**
   - Click "New Project"
   - Select "Deploy from GitHub repo"
   - Choose your repository
   - Railway will auto-detect Laravel and deploy

4. **Set Environment Variables:**
   After deployment, go to your project settings and add:

   ```
   APP_NAME="2024 Election Tracker"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:YOUR_KEY_HERE
   APP_URL=https://your-app.railway.app
   SESSION_DRIVER=file
   DB_CONNECTION=sqlite
   LOG_CHANNEL=stack
   ```

   To generate `APP_KEY`, run locally:
   ```bash
   php artisan key:generate --show
   ```

5. **Trigger Redeploy:**
   - After setting variables, click "Redeploy"
   - Wait for build to complete (~2-5 minutes)

6. **Access Your Site:**
   - Railway will provide a URL like: `https://your-app.railway.app`
   - Your site is now live!

### Optional: Fetch Articles on Deploy

To fetch articles during deployment (adds 2-3 minutes):
- Edit `nixpacks.toml`, add to build phase:
  ```toml
  'php artisan articles:fetch'
  ```

### Persistent Data

Railway's file system is ephemeral, meaning your SQLite database will reset on each deploy. For production, consider:

1. **Mount a Volume:** Add a persistent volume in Railway for `/app/database`
2. **Use PostgreSQL:** Railway offers free PostgreSQL - better for production

## Alternative: Deploy to Fly.io

Fly.io also has a generous free tier.

1. **Install flyctl:**
   ```bash
   brew install flyctl
   ```

2. **Launch:**
   ```bash
   fly launch
   fly secrets set APP_KEY=$(php artisan key:generate --show)
   fly deploy
   ```

## Alternative: Deploy to Render

Render offers free web services (limited).

1. Go to [render.com](https://render.com)
2. Create "New Web Service"
3. Connect GitHub repository
4. Use build command: `composer install && npm ci && npm run build`
5. Use start command: `php artisan serve --host=0.0.0.0 --port=$PORT`

## Local Testing of Production Build

Before deploying, test locally:

```bash
# Build production assets
npm run build

# Set APP_ENV=production in .env
# Test with production settings
php artisan serve
```

## Troubleshooting

**Database not persisting:**
- Add a volume mount in Railway dashboard
- Or use PostgreSQL instead of SQLite

**Assets not loading:**
- Check APP_URL is set to your Railway URL
- Verify `npm run build` ran during deployment

**500 Error:**
- Enable `APP_DEBUG=true` temporarily to see error
- Check Railway logs in dashboard
- Verify APP_KEY is set

**Missing candidates/articles:**
- Check if seeders ran (view Railway build logs)
- Manually run: `php artisan db:seed --class=StateSeeder --force`
