# 🎓 VerbLY - Online Tutoring Platform

VerbLY is a comprehensive online tutoring platform built with Laravel that connects students with qualified tutors for personalized learning sessions.

## ✨ Features

### For Students
- 🔍 Browse and search qualified tutors by subject
- 📅 Book tutoring sessions with preferred tutors
- 💬 Real-time chat with tutors
- ⭐ Rate and review tutors after sessions
- 📊 Track booking history and upcoming sessions
- 💳 Secure payment processing

### For Tutors
- 📧 Instant email notifications for new bookings
- 🔔 Real-time notification badges for pending requests
- 📊 Organized dashboard with pending and upcoming sessions
- ✅ Easy booking approval system
- 💬 Chat with students
- 📈 View ratings and reviews
- 💰 Track earnings and session history

### For Administrators
- 👥 Manage users (students and tutors)
- ✅ Approve tutor applications
- 📊 View platform statistics
- 🔍 Monitor bookings and sessions
- 📝 Handle feedback and support

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)
- Node.js & NPM (for frontend assets)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd VerbLY
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Clear caches**
   ```bash
   php artisan config:clear
   php artisan view:clear
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

   Visit: `http://localhost:8000`

### Windows Users - Easy Setup

Use the provided batch files for quick setup:

1. **First time setup:** Double-click `setup.bat`
2. **Start server:** Double-click `start-server.bat`
3. **View logs:** Double-click `view-logs.bat`
4. **Clear caches:** Double-click `clear-caches.bat`

## 📧 Email Configuration

### Development (Default)
Emails are logged to `storage/logs/laravel.log`

```env
MAIL_MAILER=log
```

### Production Setup

#### Using Gmail
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="VerbLY"
```

#### Using SendGrid
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@verbly.com
MAIL_FROM_NAME="VerbLY"
```

## 🎯 Booking System

### How It Works

1. **Student books a tutor**
   - Student selects tutor and fills booking form
   - Booking created with "Pending" status
   - Email notification sent to tutor automatically
   - Notification badge appears on tutor's navigation

2. **Tutor receives notification**
   - Email with booking details
   - Red badge on "My Bookings" navigation
   - Pending booking appears in dashboard

3. **Tutor approves booking**
   - Reviews booking details
   - Clicks "Approve Booking"
   - Status changes to "Approved"
   - Badge count decreases
   - Booking moves to upcoming sessions

### Booking Statuses

| Status | Color | Description |
|--------|-------|-------------|
| Pending | 🟡 Yellow | Waiting for tutor approval |
| Approved | 🟢 Green | Tutor approved the session |
| Cancelled | 🔴 Red | Cancelled by student or tutor |

## 🧪 Testing

### Quick Test
1. Login as student → Book a tutor
2. Check logs: `notepad storage\logs\laravel.log`
3. Login as tutor → See badge 🔴 1
4. Check dashboard → See pending booking
5. Click "Approve" → Badge decreases

### Test Accounts
After seeding, you'll have test accounts for:
- Students
- Tutors
- Administrators

## 🛠️ Tech Stack

- **Backend:** Laravel 11.x
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Frontend:** Blade Templates, Tailwind CSS
- **Real-time:** Laravel Echo, Pusher
- **Authentication:** Laravel Sanctum
- **Email:** Laravel Mail

## 📁 Project Structure

```
VerbLY/
├── app/
│   ├── Console/Commands/     # Custom artisan commands
│   ├── Events/               # Event classes
│   ├── Http/Controllers/     # Application controllers
│   ├── Mail/                 # Email notification classes
│   ├── Models/               # Eloquent models
│   └── Policies/             # Authorization policies
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   └── views/                # Blade templates
├── routes/
│   └── web.php               # Web routes
└── storage/
    └── logs/                 # Application logs
```

## 🔧 Useful Commands

### Clear Caches
```bash
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

### Update Booking Statuses
```bash
php artisan bookings:update-status
```

### View Routes
```bash
php artisan route:list
```

### Check Application Status
```bash
php artisan about
```

## 🐛 Troubleshooting

### Badge not showing
```bash
php artisan config:clear
php artisan view:clear
```
Then refresh browser (Ctrl + F5)

### Email not logged
- Check `MAIL_MAILER=log` in `.env`
- Check `storage/logs/laravel.log` exists
- Verify tutor has valid email address

### 500 Error
1. Check `storage/logs/laravel.log` for details
2. Clear all caches
3. Run `composer dump-autoload`
4. Restart server

### Database locked
Close any database browser tools and try again

## 🔐 Security

- All routes are protected with authentication middleware
- Authorization policies control access to resources
- CSRF protection enabled on all forms
- Password hashing using bcrypt
- SQL injection prevention via Eloquent ORM

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📞 Support

For issues or questions:
1. Check `storage/logs/laravel.log` for errors
2. Review the documentation
3. Open an issue on GitHub

## 🎉 Acknowledgments

Built with [Laravel](https://laravel.com) - The PHP Framework for Web Artisans

---

**Version:** 1.0  
**Last Updated:** May 20, 2026  
**Status:** ✅ Production Ready
