# 🚀 Quick Deploy Guide

## ⚠️ Important: Firebase Limitation

**Firebase Hosting cannot run PHP/Laravel backends.** You have two options:

## ✅ Recommended: Railway.app (Easiest - Full Stack)

Deploy both frontend and backend in 5 minutes:

### 1. Push to GitHub
```bash
cd thesis-system
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/YOUR_USERNAME/thesis-system.git
git push -u origin main
```

### 2. Deploy on Railway
1. Go to https://railway.app
2. Sign up with GitHub
3. Click "New Project" → "Deploy from GitHub repo"
4. Select your repository
5. Add MySQL database: Click "New" → "Database" → "MySQL"
6. Done! Both services deploy automatically

### 3. Configure Environment Variables

**Backend Variables:**
```env
APP_KEY=base64:YOUR_KEY_HERE
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=${{MYSQL_HOST}}
DB_PORT=${{MYSQL_PORT}}
DB_DATABASE=${{MYSQL_DATABASE}}
DB_USERNAME=${{MYSQL_USER}}
DB_PASSWORD=${{MYSQL_PASSWORD}}
```

**Frontend Variables:**
```env
REACT_APP_API_URL=https://your-backend.railway.app/api
```

### 4. Run Migrations
```bash
railway run php artisan migrate --force
railway run php artisan db:seed --force
```

**Done! Your app is live! 🎉**

---

## Option 2: Firebase (Frontend) + Heroku (Backend)

### Deploy Backend to Heroku

```bash
cd thesis-system/backend

# Install Heroku CLI first
# Windows: choco install heroku-cli
# Mac: brew tap heroku/brew && brew install heroku

heroku login
heroku create your-thesis-backend
heroku addons:create cleardb:ignite

# Set environment
heroku config:set APP_KEY=$(php artisan key:generate --show)
heroku config:set APP_ENV=production

# Create Procfile
echo "web: vendor/bin/heroku-php-apache2 public/" > Procfile

# Deploy
git init
git add .
git commit -m "Deploy"
heroku git:remote -a your-thesis-backend
git push heroku main

# Run migrations
heroku run php artisan migrate --force
heroku run php artisan db:seed --force
```

### Deploy Frontend to Firebase

```bash
cd thesis-system/frontend

# Install Firebase CLI
npm install -g firebase-tools

# Login
firebase login

# Initialize (already configured)
# Just deploy
npm run build
firebase deploy
```

**Update frontend API URL:**
Edit `frontend/.env.production`:
```env
REACT_APP_API_URL=https://your-thesis-backend.herokuapp.com/api
```

Then rebuild and redeploy:
```bash
npm run build
firebase deploy
```

---

## 🎯 Which Option Should You Choose?

### Choose Railway if:
- ✅ You want the easiest deployment
- ✅ You want both services in one place
- ✅ You want automatic deployments from GitHub
- ✅ You want built-in database management

### Choose Firebase + Heroku if:
- ✅ You specifically want Firebase Hosting
- ✅ You're familiar with Heroku
- ✅ You want more control over each service

---

## 📋 Post-Deployment Checklist

After deployment, test these:

- [ ] Can access frontend URL
- [ ] Can access backend API (test: /api/categories)
- [ ] Can register new user
- [ ] Can login as admin (admin@thesisconnect.com / admin123)
- [ ] Can browse theses
- [ ] Can upload thesis
- [ ] Plagiarism checker works
- [ ] PDF viewer works
- [ ] Search works

---

## 🆘 Need Help?

### Backend not responding?
- Check logs: `railway logs` or `heroku logs --tail`
- Verify database connection
- Ensure migrations ran successfully

### Frontend can't connect to backend?
- Check REACT_APP_API_URL is correct
- Update backend CORS settings
- Check browser console for errors

### Database issues?
- Verify credentials in environment variables
- Check if database service is running
- Try running migrations again

---

## 📚 Detailed Guides

- **Railway Deployment**: See `RAILWAY_DEPLOYMENT.md`
- **Firebase Deployment**: See `FIREBASE_DEPLOYMENT_GUIDE.md`
- **All Commands**: See `DEPLOYMENT_COMMANDS.md`

---

**Ready to deploy? Choose Railway for the easiest experience!**
