# 🚀 Cara Upload Project Eventique ke GitHub

## 📋 Prerequisites

### **1. Install Git**
- Download Git dari: https://git-scm.com/download/windows
- Install dengan setting default
- Restart Command Prompt/PowerShell setelah install

### **2. Buat GitHub Account**
- Daftar di: https://github.com
- Verify email Anda

## 🔧 Setup Git (First Time Only)

Buka Command Prompt atau PowerShell dan jalankan:

```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

## 📁 Upload Project ke GitHub

### **Step 1: Initialize Git Repository**

Di folder project (`C:\xampp\htdocs\eventique`):

```bash
git init
```

### **Step 2: Add All Files**

```bash
git add .
```

### **Step 3: Create First Commit**

```bash
git commit -m "Initial commit: Eventique Event Management System

Features:
- Role-based authentication (Admin, Vendor, Customer)
- Event management with budget tracking
- Vendor request and approval system
- Review and rating system
- Gallery inspirasi with favorites
- WhatsApp integration for vendor communication
- Auto-fill budget from approved vendor requests
- Responsive design with modern UI"
```

### **Step 4: Create GitHub Repository**

1. **Login ke GitHub**
2. **Klik tombol "+" di kanan atas** → "New repository"
3. **Repository name**: `eventique`
4. **Description**: `Event Management System - PHP CodeIgniter`
5. **Set to Public** (atau Private jika ingin)
6. **JANGAN centang** "Add a README file" (karena sudah ada)
7. **Klik "Create repository"**

### **Step 5: Connect Local to GitHub**

Copy URL repository yang baru dibuat, lalu jalankan:

```bash
git remote add origin https://github.com/YOUR_USERNAME/eventique.git
git branch -M main
git push -u origin main
```

Ganti `YOUR_USERNAME` dengan username GitHub Anda.

## 🔐 Authentication

### **Option 1: Personal Access Token (Recommended)**

1. **GitHub Settings** → **Developer settings** → **Personal access tokens** → **Tokens (classic)**
2. **Generate new token (classic)**
3. **Select scopes**: `repo` (full control)
4. **Copy token** dan simpan di tempat aman
5. **Saat diminta password**, gunakan token ini (bukan password GitHub)

### **Option 2: GitHub CLI (Alternative)**

```bash
# Install GitHub CLI dari: https://cli.github.com
gh auth login
```

## 📝 .gitignore File

Pastikan file `.gitignore` sudah ada dan berisi:

```gitignore
# CodeIgniter
application/logs/*
!application/logs/index.html
!application/logs/.htaccess

# User uploads (optional - comment out if you want to include uploads)
uploads/*
!uploads/index.html
!uploads/.htaccess

# Environment files
.env
*.env

# IDE files
.vscode/
.idea/
*.sublime-*

# OS files
.DS_Store
Thumbs.db

# Temporary files
*.tmp
*.temp
*.log

# Database backups
*.sql.backup
*.sql.bak

# Node modules (if any)
node_modules/

# Composer
vendor/
composer.lock
```

## 🔄 Future Updates

Untuk update project di masa depan:

```bash
# Add changes
git add .

# Commit with message
git commit -m "Update: describe your changes here"

# Push to GitHub
git push origin main
```

## 📊 Repository Structure

Setelah upload, struktur di GitHub akan terlihat seperti:

```
eventique/
├── 📁 application/
├── 📁 database/
├── 📁 system/
├── 📁 tools/
├── 📁 uploads/
├── 📄 index.php
├── 📄 .htaccess
├── 📄 .gitignore
├── 📄 README.md (optional)
└── 📄 other files...
```

## 🎯 Tips

### **Good Commit Messages:**
- `feat: add gallery inspirasi feature`
- `fix: resolve review rating bug`
- `update: improve budget auto-fill logic`
- `docs: add setup instructions`

### **Branch Strategy (Advanced):**
```bash
# Create feature branch
git checkout -b feature/new-feature

# Work on feature...
git add .
git commit -m "feat: add new feature"

# Push feature branch
git push origin feature/new-feature

# Create Pull Request di GitHub
# Merge ke main branch
```

## 🚨 Troubleshooting

### **Error: "git not recognized"**
- Install Git dari https://git-scm.com
- Restart terminal setelah install

### **Error: "Permission denied"**
- Gunakan Personal Access Token sebagai password
- Atau setup SSH key

### **Error: "Repository not found"**
- Check URL repository
- Pastikan repository sudah dibuat di GitHub

### **Large File Warning**
- File > 100MB akan ditolak GitHub
- Gunakan Git LFS untuk file besar
- Atau exclude dari .gitignore

## 📞 Need Help?

Jika ada error atau masalah:
1. Copy exact error message
2. Check GitHub documentation
3. Ask for help dengan detail error

Selamat! Project Eventique Anda akan segera tersedia di GitHub! 🎉