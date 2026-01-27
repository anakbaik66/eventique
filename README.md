# 🎉 Eventique - Event Management System

Platform perencanaan event terbaik di Indonesia. Kelola vendor, anggaran, dan checklist dalam satu tempat.

## ✨ Features

- **Event Management**: Buat dan kelola berbagai event dengan mudah
- **Budget Planning**: Kontrol anggaran dengan tracking estimasi vs realisasi
- **Vendor Directory**: Direktori vendor terverifikasi dengan sistem rating
- **Auto Checklist**: Checklist otomatis berdasarkan jenis vendor
- **User Authentication**: Sistem login untuk customer, vendor, dan admin
- **Dashboard Analytics**: Overview progress event dan statistik

## 🚀 Installation

### Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx
- CodeIgniter 3.x

### Setup
1. Clone repository:
```bash
git clone https://github.com/username/eventique.git
cd eventique
```

2. Import database:
```bash
mysql -u root -p eventique < database/eventique.sql
```

3. Configure database:
```php
// application/config/database.php
$db['default']['hostname'] = 'localhost';
$db['default']['username'] = 'your_username';
$db['default']['password'] = 'your_password';
$db['default']['database'] = 'eventique';
```

4. Set base URL:
```php
// application/config/config.php
$config['base_url'] = 'http://your-domain.com/';
```

## 📱 Usage

### For Customers:
1. Register akun baru
2. Buat event dan set budget
3. Pilih vendor dari direktori
4. Track progress dengan checklist
5. Monitor anggaran real-time

### For Vendors:
1. Apply sebagai vendor
2. Tunggu verifikasi admin
3. Kelola profil dan portfolio
4. Terima assignment dari customer

### For Admins:
1. Verifikasi vendor applications
2. Monitor sistem dan users
3. Kelola master data

## 🛠️ Tech Stack

- **Backend**: PHP (CodeIgniter 3)
- **Database**: MySQL
- **Frontend**: Bootstrap 5, jQuery
- **Icons**: Bootstrap Icons
- **Animations**: AOS (Animate On Scroll)

## 📊 Database Schema

- `user` - User accounts (customer, vendor, admin)
- `event` - Event data and budgets
- `vendor` - Vendor profiles and info
- `event_vendor` - Vendor assignments to events
- `budget` - Budget items and tracking
- `checklist` - Task management per event

## 🔧 Configuration

### Environment Setup
```php
// application/config/config.php
$config['encryption_key'] = 'your-32-character-key';
$config['sess_driver'] = 'files';
$config['sess_save_path'] = NULL;
```

### Email Configuration (Optional)
```php
// application/config/email.php
$config['protocol'] = 'smtp';
$config['smtp_host'] = 'your-smtp-host';
$config['smtp_user'] = 'your-email';
$config['smtp_pass'] = 'your-password';
```

## 🚀 Deployment

### Option 1: Shared Hosting
1. Upload files via FTP/File Manager
2. Import database via phpMyAdmin
3. Update config files with production settings

### Option 2: VPS/Cloud
1. Setup LAMP stack
2. Clone repository
3. Configure virtual host
4. Setup SSL certificate

### Option 3: Docker
```dockerfile
FROM php:7.4-apache
COPY . /var/www/html/
RUN docker-php-ext-install mysqli pdo pdo_mysql
```

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Team

- **Developer**: [Your Name]
- **Designer**: [Designer Name]
- **Project Manager**: [PM Name]

## 📞 Support

- Email: support@eventique.id
- WhatsApp: +62 812 3456 7890
- Documentation: [Wiki](https://github.com/username/eventique/wiki)

## 🎯 Roadmap

- [ ] Mobile app (React Native)
- [ ] Payment gateway integration
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] API for third-party integrations

---

Made with ❤️ in Indonesia