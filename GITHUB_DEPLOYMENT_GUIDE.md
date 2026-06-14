# Deploy Maya Surf Club to GitHub

## Step 1: Initialize Git Repository (if not already done)

```bash
cd "c:\xampp\htdocs\maya-surf-club-color bd"
git init
```

---

## Step 2: Create GitHub Repository

### Option A: Via GitHub Web UI (Easiest)
1. Go to https://github.com/new
2. Create new repository:
   - **Repository name:** `maya-surf-club` (or similar)
   - **Description:** "🏄 Maya Surf Club Booking System - Full-stack web app with Firebase auth"
   - **Visibility:** Choose `Public` (open-source) or `Private` (enterprise)
   - **Initialize:** Do NOT check "Initialize with README" (we'll add later)
   - Click **Create Repository**

### Option B: GitHub CLI
```bash
# Install: https://cli.github.com
gh repo create maya-surf-club --source=. --remote=origin --push
```

---

## Step 3: Configure Git User (First Time Only)

```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

---

## Step 4: Add Remote Repository

After creating the GitHub repo, you'll see this in the GitHub UI:

```bash
git remote add origin https://github.com/YOUR-USERNAME/maya-surf-club.git
git branch -M main
```

Replace `YOUR-USERNAME` with your actual GitHub username.

---

## Step 5: Create Initial Commit

```bash
git add .
git status  # Review what will be committed (should NOT include .env files!)
git commit -m "Initial commit: Maya Surf Club booking system

- Full-stack web application
- Firebase authentication
- Booking management system
- Admin dashboard
- Email notifications
- PDF certificate generation
"
```

---

## Step 6: Push to GitHub

```bash
git push -u origin main
```

If prompted for credentials:
- **Username:** Your GitHub username
- **Password:** Use GitHub Personal Access Token (not your password!)

### Generate GitHub Personal Access Token:
1. Go to https://github.com/settings/tokens
2. Click "Generate new token"
3. Select scopes: `repo` (all)
4. Copy token and use as password when `git push` prompts

---

## Step 7: Verify on GitHub

Visit: https://github.com/YOUR-USERNAME/maya-surf-club

You should see all your files uploaded!

---

## Step 8: Create README.md (Recommended)

Add documentation to your repo:

```bash
# Create a professional README
# See GITHUB_README_TEMPLATE.md in this folder
```

---

## Step 9: Setup GitHub Actions (CI/CD) [OPTIONAL]

Create `.github/workflows/ci.yml`:

```yaml
name: Tests & Security

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.1'
      - run: composer install
      - run: ./vendor/bin/phpunit
```

---

## Troubleshooting

### Error: "fatal: not a git repository"
```bash
git init  # Initialize repo first
```

### Error: "remote origin already exists"
```bash
git remote remove origin
git remote add origin https://github.com/YOUR-USERNAME/maya-surf-club.git
```

### Can't push (Authentication failed)
Use Personal Access Token instead of password:
https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/creating-a-personal-access-token

### What if .env was accidentally pushed?
```bash
# NEVER commit .env - rotate all secrets immediately!
git rm --cached .env
git commit -m "Remove .env from git history"
git push

# Then rotate: Firebase keys, email passwords, admin credentials
```

---

## Quick Reference Commands

```bash
# See changes
git status

# Add specific files
git add filename.php

# Add all (except .gitignore'd)
git add .

# Commit
git commit -m "Your message"

# Push to GitHub
git push origin main

# Pull latest from GitHub
git pull origin main

# Create new branch
git checkout -b feature/new-feature

# Push new branch
git push -u origin feature/new-feature
```

---

## GitHub Best Practices for Your Project

### 1. **Branching Strategy**
```
main → production code only
  └─ develop → staging/testing
       └─ feature/chatbot-fix → work branches
```

### 2. **Commit Messages**
```
✅ Good:
git commit -m "Fix: Chatbot topic detection for certificate queries"
git commit -m "Feat: Add rate limiting to booking endpoint"

❌ Avoid:
git commit -m "fixed stuff"
git commit -m "update"
```

### 3. **Before Pushing**
- ✅ Verify .env NOT in staging area: `git status`
- ✅ Run tests: `./vendor/bin/phpunit`
- ✅ Check security: Look for hardcoded credentials

### 4. **Add Documentation**
- README.md → Project overview
- CONTRIBUTING.md → How to contribute
- DEPLOYMENT.md → How to deploy
- API.md → API endpoints

---

## Next: Setup for Team Collaboration

### Invite Collaborators
1. GitHub repo → Settings → Collaborators
2. Add team member by username
3. Set permissions (read/write)

### Protect Main Branch
1. Settings → Branches → Add rule
2. Require pull request reviews before merge
3. Require status checks (CI/CD)

---

**Ready? Start with Step 1 above!** 🚀
