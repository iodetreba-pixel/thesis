# Railway.app Deployment Guide (Recommended)

Railway.app is the easiest way to deploy your full-stack application (both frontend and backend).

## Why Railway.app?

✅ Deploy both frontend and backend together
✅ Built-in MySQL database
✅ Automatic deployments from GitHub
✅ Free tier available ($5 credit/month)
✅ Easy environment variable management
✅ No complex configuration needed

## Step-by-Step Deployment

### 1. Prepare Your Repository

Make sure your code is pushed to GitHub:

```bash
cd thesis-system
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/yourusername/thesis-system.git
git push -u origin main
```

### 2. Sign Up for Railway

1. Go to https://railway.app
2. Sign up with GitHub
3. Authorize Railway to access your repositories

### 3. Create New Project

1. Click "New Project"
2. Select "Deploy from GitHub repo"
3. Choose your `thesis-system` repository
4. Railway will detect both frontend and backend

### 4. Deploy Backend (Laravel)

#### Add MySQL Database

1. Click "New" → "Database" → "Add MySQL"
2. Railway will create a MySQL database
3. Note the connection details

#### Configure Backend Service

1. Select the backend service
2. Go to "Settings"
3. Set Root Directory: `backend`
4. Set Build Command: `composer install --no-dev --optimize-autoloader`
5. Set Start Command: `php artisan serve --host=0.0.0.0 --port=$PORT`

#### Add Environment Variables

Go to "Variables" tab and add:

```env
APP_NAME="ThesisConnect"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://your-backend.railway.app

DB_CONNECTION=mysql
DB_HOST=${{MYSQL_HOST}}
DB_PORT=${{MYSQL_PORT}}
DB_DATABASE=${{MYSQL_DATABASE}}
DB_USERNAME=${{MYSQL_USER}}
DB_PASSWORD=${{MYSQL_PASSWORD}}

SESSION_DRIVER=file
QUEUE_CONNECTION=sync

CORS_ALLOWED_ORIGINS=https://your-frontend.railway.app
```

**Generate APP_KEY:**
```bash
cd thesis-system/backend
php artisan key:generate --show
```

#### Run Migrations

After deployment, open Railway CLI or use the web console:

```bash
php artisan migrate --force
php artisan db:seed --force
```

### 5. Deploy Frontend (React)

#### Configure Frontend Service

1. Select the frontend service
2. Go to "Settings"
3. Set Root Directory: `frontend`
4. Set Build Command: `npm install && npm run build`
5. Set Start Command: `npx serve -s build -p $PORT`

#### Add Environment Variables

Go to "Variables" tab and add:

```env
REACT_APP_API_URL=https://your-backend.railway.app/api
```

Replace `your-backend.railway.app` with your actual backend URL from Railway.

### 6. Update Backend CORS

After getting your frontend URL, update backend CORS:

Edit `backend/config/cors.php`:

```php
'allowed_origins' => [
    'https://your-frontend.railway.app',
    'http://localhost:3000', // for local development
],
```

Commit and push changes:

```bash
git add .
git commit -m "Update CORS for production"
git push
```

Railway will automatically redeploy.

### 7. Set Up Custom Domain (Optional)

1. Go to "Settings" → "Domains"
2. Click "Generate Domain" for free Railway subdomain
3. Or add your custom domain

## File Structure for Railway

Railway will automatically detect:

```
thesis-system/
├── backend/           # Laravel API
│   ├── composer.json
│   └── artisan
├── frontend/          # React App
│   ├── package.json
│   └── public/
└── railway.json       # Optional: Railway config
```

## Create Railway Configuration (Optional)

Create `thesis-system/railway.json`:

```json
{
  "$schema": "https://railway.app/railway.schema.json",
  "build": {
    "builder": "NIXPACKS"
  },
  "deploy": {
    "numReplicas": 1,
    "restartPolicyType": "ON_FAILURE",
    "restartPolicyMaxRetries": 10
  }
}
```

## Monitoring and Logs

1. **View Logs**: Click on service → "Logs" tab
2. **Metrics**: Monitor CPU, memory, and network usage
3. **Deployments**: View deployment history and rollback if needed

## Troubleshooting

### Backend Issues

**500 Error:**
- Check logs for errors
- Verify database connection
- Ensure migrations ran successfully
- Check APP_KEY is set

**Database Connection Failed:**
- Verify MySQL service is running
- Check environment variables are correct
- Ensure database variables are linked: `${{MYSQL_HOST}}`

### Frontend Issues

**API Connection Failed:**
- Verify REACT_APP_API_URL is correct
- Check backend CORS settings
- Ensure backend is deployed and running

**Build Failed:**
- Check Node.js version compatibility
- Verify all dependencies are in package.json
- Check for syntax errors in code

## Cost Estimation

Railway Free Tier:
- $5 credit per month
- Enough for small to medium traffic
- Automatic sleep after inactivity (can disable with paid plan)

Paid Plan:
- $5/month base + usage
- No sleep
- Better performance

## Alternative: Deploy Frontend to Firebase, Backend to Railway

If you prefer Firebase Hosting for frontend:

1. Deploy backend to Railway (follow steps above)
2. Deploy frontend to Firebase Hosting (see FIREBASE_DEPLOYMENT_GUIDE.md)
3. Update REACT_APP_API_URL to Railway backend URL
4. Update backend CORS to allow Firebase domain

## Next Steps

1. ✅ Push code to GitHub
2. ✅ Create Railway account
3. ✅ Deploy backend with MySQL
4. ✅ Run migrations and seeders
5. ✅ Deploy frontend
6. ✅ Update environment variables
7. ✅ Test the application
8. ✅ Set up custom domain (optional)

## Support

- Railway Docs: https://docs.railway.app
- Railway Discord: https://discord.gg/railway
- Railway Status: https://status.railway.app

---

**Ready to deploy? Follow the steps above and your application will be live in minutes!**
