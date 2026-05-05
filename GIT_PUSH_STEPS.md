# Fix Git Push Error - Step by Step

## Your Error
```
error: src refspec main does not match any
error: failed to push some refs to 'https://github.com/Rogelynconiate/thesis.git'
```

This means you haven't committed your files yet!

## Solution - Run These Commands in Order

### Step 1: Check Git Status
```powershell
git status
```

### Step 2: Add All Files
```powershell
git add .
```

### Step 3: Commit Files
```powershell
git commit -m "Initial commit - Thesis system with plagiarism checker"
```

### Step 4: Check Current Branch
```powershell
git branch
```

If you see `master` instead of `main`, either:
- **Option A**: Rename to main
  ```powershell
  git branch -M main
  ```
- **Option B**: Push to master
  ```powershell
  git push -u origin master
  ```

### Step 5: Push to GitHub
```powershell
git push -u origin main
```

## Complete Command Sequence

Copy and paste these commands one by one:

```powershell
# 1. Add all files
git add .

# 2. Commit files
git commit -m "Initial commit - Thesis system"

# 3. Rename branch to main (if needed)
git branch -M main

# 4. Push to GitHub
git push -u origin main
```

## If You Get Authentication Error

If you see "Authentication failed", you need to use a Personal Access Token:

1. Go to GitHub.com
2. Click your profile → Settings
3. Developer settings → Personal access tokens → Tokens (classic)
4. Generate new token (classic)
5. Select scopes: `repo` (all)
6. Copy the token
7. Use it as your password when pushing

## Alternative: Use GitHub Desktop

If command line is giving you trouble:

1. Download GitHub Desktop: https://desktop.github.com
2. Open GitHub Desktop
3. File → Add Local Repository
4. Select your `thesis-system` folder
5. Click "Publish repository"
6. Done!

## After Successful Push

Once your code is on GitHub, you can deploy to Railway:

1. Go to https://railway.app
2. Sign up with GitHub
3. New Project → Deploy from GitHub repo
4. Select `Rogelynconiate/thesis`
5. Railway will automatically deploy!

---

**Need help? Run the commands above in order and let me know if you get any errors!**
