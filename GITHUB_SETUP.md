# Tutorial: Uploading Your Project to a New GitHub Repository

This guide will walk you through the process of moving your local Laravel project to a brand-new repository on GitHub.

## Prerequisites
1.  A [GitHub account](https://github.com/).
2.  [Git installed](https://git-scm.com/) on your computer.

---

## Step 1: Create a New Repository on GitHub
1.  Log in to your GitHub account.
2.  Click the **+** icon in the top-right corner and select **New repository**.
3.  Name your repository (e.g., `frontend-hny-studio-new`).
4.  Choose **Public** or **Private**.
5.  **CRITICAL:** Do NOT initialize the repository with a README, license, or .gitignore. We will push your existing local files.
6.  Click **Create repository**.
7.  Copy the URL of your new repository (it should look like `https://github.com/YourUsername/your-repo-name.git`).

---

## Step 2: Prepare Your Local Project
Open your terminal (CMD or PowerShell) in the project directory: `c:\laragon\www\frontend-hny-studio`.

### 1. Check Git Status
See if you have any unsaved changes:
```powershell
git status
```

### 2. Save Your Changes
If there are modified or new files, add and commit them:
```powershell
git add .
git commit -m "Prepare project for new repository"
```

---

## Step 3: Change the Remote URL
Currently, your project points to an old repository. We need to point it to the new one you just created.

### 1. Check current remote
```powershell
git remote -v
```

### 2. Update to the new URL
Replace `YOUR_NEW_REPO_URL` with the URL you copied in Step 1:
```powershell
git remote set-url origin YOUR_NEW_REPO_URL
```

---

## Step 4: Push to the New Repository
Now, upload your code to GitHub:
```powershell
git push -u origin main
```
*(If your branch is named `master` instead of `main`, use `git push -u origin master`)*

---

## Important Security Notes ⚠️
1.  **Never push your `.env` file!** It contains sensitive database passwords and app keys. It is already listed in `.gitignore`, but always double-check.
2.  If you have large folders like `vendor` or `node_modules`, ensure they are in your `.gitignore` (they should be by default in Laravel).

---

## Troubleshooting
If you get an error like "Updates were rejected because the remote contains work that you do not have locally", ensure you did **not** check "Initialize with README" in Step 1.

If you already did, you can force the push (CAUTION: this will delete anything on the remote):
```powershell
git push -f origin main
```
