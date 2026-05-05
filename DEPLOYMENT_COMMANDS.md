# Quick Deployment Commands

## Option 1: Firebase Hosting (Frontend Only)

### Install Firebase CLI
```bash
npm install -g firebase-tools
```

### Login to Firebase
```bash
firebase login
```

### Initialize Firebase (in frontend directory)
```bash
cd thesis-system/frontend
firebase init hosting
```

Configuration:
- Public directory: `build`
- Single-page app: `Yes`
- Overwrite index.html: `No`

### Build Frontend
```bash
npm install
npm run build
```

### Deploy to Firebase
```bash
firebase deploy
```

### Your site will be live at:
```
https://your-project-id.web.app
```

---

## Option 2: Railway.app (Full Stack - Recommended)

### Prerequisites
```bash
# Push code to GitHub first
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/yourusername/thesis-system.git
git push -u origin main
```

### Deploy via Railway Dashboard

1. Go to https://railway.app
2. Click "New Project"
3. Select "Deploy from GitHub repo"
4. Choose your repository
5. Railway auto-detects and deploys both services

### Add MySQL Database

1. Click "New" → "Database" → "MySQL"
2. Database is automatically linked

### Run Migrations (via Railway CLI or Dashboard)

```bash
# Install Railway CLI
npm install -g @railway/cli

# Login
railway login

# Link to project
railway link

# Run migrations
railway run php artisan migrate --force
railway run php artisan db:seed --force
```

---

## Option 3: Heroku (Full Stack)

### Install Heroku CLI
```bash
# Windows (using Chocolatey)
choco install heroku-cli

# Or download from: https://devcenter.heroku.com/articles/heroku-cli
```

### Deploy Backend to Heroku

```bash
cd thesis-system/backend

# Login to Heroku
heroku login

# Create app
heroku create your-thesis-backend

# Add MySQL addon
heroku addons:create cleardb:ignite

# Get database URL
heroku config:get CLEARDB_DATABASE_URL

# Set environment variables
heroku config:set APP_KEY=$(php artisan key:generate --show)
heroku config:set APP_ENV=production
heroku config:set APP_DEBUG=false

# Create Procfile
echo "web: vendor/bin/heroku-php-apache2 public/" > Procfile

# Deploy
git init
git add .
git commit -m "Deploy to Heroku"
heroku git:remote -a your-thesis-backend
git push heroku main

# Run migrations
heroku run php artisan migrate --force
heroku run php artisan db:seed --force
```

### Deploy Frontend to Firebase

```bash
cd thesis-system/frontend

# Update API URL
echo "REACT_APP_API_URL=https://your-thesis-backend.herokuapp.com/api" > .env.production

# Build and deploy
npm run build
firebase deploy
```

---

## Environment Variables Setup

### Backend (.env for production)

```env
APP_NAME="ThesisConnect"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://your-backend-url.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password

CORS_ALLOWED_ORIGINS=https://your-frontend-url.com
```

### Frontend (.env.production)

```env
REACT_APP_API_URL=https://your-backend-url.com/api
```

---

## Post-Deployment Checklist

### Backend
- [ ] Database connected successfully
- [ ] Migrations ran without errors
- [ ] Seeders created admin user and categories
- [ ] API endpoints responding (test: /api/categories)
- [ ] CORS configured for frontend domain
- [ ] File uploads working (storage configured)
- [ ] APP_DEBUG=false in production

### Frontend
- [ ] Build completed without errors
- [ ] API URL pointing to production backend
- [ ] Can login with admin credentials
- [ ] Can browse theses
- [ ] Can upload thesis (if logged in)
- [ ] PDF viewer working
- [ ] Search functionality working

### Testing
- [ ] Register new user
- [ ] Login as admin (admin@thesisconnect.com / admin123)
- [ ] Upload a thesis
- [ ] Check plagiarism detection
- [ ] Download PDF
- [ ] Test on mobile device

---

## Troubleshooting

### Frontend can't connect to backend
```bash
# Check CORS settings in backend/config/cors.php
# Verify REACT_APP_API_URL is correct
# Check browser console for errors
```

### Backend 500 error
```bash
# Check logs
heroku logs --tail  # for Heroku
railway logs        # for Railway

# Common issues:
# - APP_KEY not set
# - Database connection failed
# - Missing migrations
```

### Database connection failed
```bash
# Verify database credentials
# Check if database service is running
# Test connection manually
```

---

## Quick Test Commands

### Test Backend API
```bash
curl https://your-backend-url.com/api/categories
```

### Test Frontend
```bash
# Open in browser
https://your-frontend-url.com
```

### Check Backend Health
```bash
curl https://your-backend-url.com/api/health
```

---

## Rollback Commands

### Railway
```bash
railway rollback
```

### Heroku
```bash
heroku rollback
```

### Firebase
```bash
firebase hosting:rollback
```

---

## Update Deployment

### Update Backend
```bash
git add .
git commit -m "Update backend"
git push  # Railway auto-deploys
# or
git push heroku main  # for Heroku
```

### Update Frontend
```bash
cd frontend
npm run build
firebase deploy
```

---

**Choose your preferred deployment method and follow the commands above!**
