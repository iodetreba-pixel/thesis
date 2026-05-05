# Firebase Deployment Guide

## Important Note

Firebase Hosting is designed for **static websites only** (HTML, CSS, JavaScript). Your Laravel backend **cannot run directly on Firebase Hosting** because it requires PHP and a server environment.

## Deployment Options

### Option 1: Hybrid Approach (Recommended)
- **Frontend**: Deploy to Firebase Hosting
- **Backend**: Deploy to a PHP hosting service (see alternatives below)

### Option 2: Full Firebase (Complex)
- Convert Laravel backend to Firebase Cloud Functions (requires significant refactoring)
- Use Firebase Firestore instead of MySQL
- Not recommended for existing Laravel applications

## Frontend Deployment to Firebase Hosting

### Prerequisites
1. Install Firebase CLI:
   ```bash
   npm install -g firebase-tools
   ```

2. Login to Firebase:
   ```bash
   firebase login
   ```

### Step 1: Initialize Firebase in Frontend

```bash
cd thesis-system/frontend
firebase init
```

Select:
- ✅ Hosting
- Choose existing project or create new one
- Public directory: `build`
- Single-page app: `Yes`
- Automatic builds with GitHub: `No` (for now)

### Step 2: Build Frontend

```bash
npm run build
```

### Step 3: Deploy Frontend

```bash
firebase deploy
```

Your frontend will be live at: `https://your-project-id.web.app`

## Backend Deployment Options

Since Laravel cannot run on Firebase Hosting, here are your options:

### Option A: Heroku (Free Tier Available)
1. Create Heroku account
2. Install Heroku CLI
3. Deploy Laravel app to Heroku
4. Use ClearDB MySQL addon

### Option B: Railway.app (Recommended)
1. Connect GitHub repository
2. Automatic deployment
3. Built-in MySQL database
4. Free tier available

### Option C: DigitalOcean App Platform
1. Connect repository
2. Configure build settings
3. Add managed database
4. $5/month minimum

### Option D: Traditional Shared Hosting
- Hostinger
- Namecheap
- SiteGround
- Upload via FTP/cPanel

## Configuration After Deployment

### Update Frontend API URL

Edit `frontend/src/services/api.js`:

```javascript
const API_URL = process.env.REACT_APP_API_URL || 'https://your-backend-url.com/api';
```

Create `frontend/.env.production`:

```env
REACT_APP_API_URL=https://your-backend-url.com/api
```

### Update Backend CORS

Edit `backend/config/cors.php`:

```php
'allowed_origins' => [
    'https://your-project-id.web.app',
    'https://your-project-id.firebaseapp.com',
],
```

## Complete Deployment Steps

### 1. Deploy Backend First

Choose one of the backend hosting options above and deploy your Laravel application.

**Important Backend Configuration:**
- Set up MySQL database
- Run migrations: `php artisan migrate`
- Run seeders: `php artisan db:seed`
- Configure `.env` file with production settings
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`

### 2. Update Frontend Configuration

Update the API URL in your frontend to point to your deployed backend.

### 3. Build and Deploy Frontend

```bash
cd thesis-system/frontend
npm run build
firebase deploy
```

## Files Created for Firebase Hosting

I'll create the necessary configuration files for Firebase Hosting deployment.

---

## Alternative: Deploy Everything to Railway.app

Railway.app can host both frontend and backend together:

1. **Create Railway account**: https://railway.app
2. **Connect GitHub repository**
3. **Add MySQL database** from Railway marketplace
4. **Configure environment variables**
5. **Deploy automatically**

This is the easiest option for full-stack deployment!

---

## Need Help?

If you want to proceed with:
- **Firebase Hosting (frontend only)**: I'll create the config files
- **Railway.app (full-stack)**: I'll create a deployment guide
- **Heroku (full-stack)**: I'll create Heroku config files

Let me know which option you prefer!
