# Church Attendance Management System

A comprehensive church attendance management system built with Laravel 12, featuring biometric integration, real-time monitoring, and advanced reporting capabilities.

## 🌟 Features

### **Core Features**
- **Multi-Biometric Authentication**: Fingerprint, face recognition, RFID card support
- **Real-time Monitoring**: Live attendance tracking and device status
- **Device Management**: ZKTeco-compatible device integration
- **Employee Management**: Complete CRUD operations for employee data
- **Advanced Reporting**: Comprehensive reports with export capabilities

### **Management Features**
- **Employee Management**: Full CRUD with device assignments and attendance history
- **Device Management**: Real-time monitoring, configuration, and sync capabilities
- **Attendance Management**: Bulk operations, filtering, and exception handling
- **Reports System**: Multiple report types with scheduling and export
- **Settings Management**: System configuration, user preferences, security

### **Technical Features**
- **RESTful API**: Complete API endpoints for all operations
- **Role-Based Access Control**: 5 user roles with permissions
- **Two-Factor Authentication**: Google 2FA support
- **Responsive Design**: Mobile-friendly interface
- **Real-time Updates**: Live data streaming

## 🚀 Quick Start

### **Prerequisites**
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & NPM

### **Installation**

1. **Clone the repository**
```bash
git clone https://github.com/jeremiathomas2/AttendanceSystem.git
cd AttendanceSystem
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database configuration**
```bash
# Configure your database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mychurch_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

6. **Start the application**
```bash
php artisan serve
```

## 🔑 Default Credentials

### **Super Admin**
- **Email**: `admin@attendance.com`
- **Password**: `Sudosu`

### **HR Admin**
- **Email**: `hr.admin@attendance.com`
- **Password**: `HRadmin123`

### **Manager**
- **Email**: `manager@attendance.com`
- **Password**: `Manager123`

## 📱 Navigation

The system features a professional navigation sidebar with:

- **Dashboard**: Real-time statistics and monitoring
- **Employees**: Complete employee management
- **Devices**: Device monitoring and configuration
- **Attendance**: Attendance records and management
- **Reports**: Comprehensive reporting system
- **Settings**: System configuration

## 🎯 Key Features

### **Employee Management**
- CRUD operations with validation
- Device assignment and management
- Attendance history tracking
- Bulk import/export functionality
- Department and position management

### **Device Management**
- Real-time status monitoring
- Connection testing and sync
- Configuration management
- Multi-device support
- Performance analytics

### **Attendance Management**
- Real-time attendance tracking
- Bulk operations and filtering
- Exception handling
- Export capabilities
- Statistics and analytics

### **Reports System**
- Multiple report types
- Scheduled reports
- Export in multiple formats
- Interactive dashboards
- Trend analysis

## 🔧 Technical Architecture

### **Backend**
- **Framework**: Laravel 12
- **Database**: MySQL 8.0
- **Authentication**: JWT + 2FA
- **API**: RESTful with rate limiting

### **Frontend**
- **CSS**: Bootstrap 5.3 + Tailwind CSS
- **JavaScript**: Vanilla JS with Bootstrap
- **Icons**: Font Awesome 6.4
- **Charts**: Chart.js

### **Security**
- CSRF Protection
- Input Validation
- Rate Limiting
- Role-Based Access
- Two-Factor Authentication

## 📊 Database Schema

### **Core Tables**
- `users` - User authentication and roles
- `employees` - Employee information
- `devices` - Attendance devices
- `attendances` - Attendance records
- `device_employees` - Device-employee relationships

### **Features**
- Soft deletes
- Timestamps
- Foreign key constraints
- Indexes for performance
- Enum fields for data integrity

## 🚀 Deployment

### **Production Setup**
1. Configure environment variables
2. Set up database
3. Run migrations and seeders
4. Configure web server (Apache/Nginx)
5. Set up SSL certificate
6. Configure cron jobs for scheduled tasks

### **Environment Variables**
```env
APP_NAME="Church Attendance"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance_db
DB_USERNAME=username
DB_PASSWORD=password

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

## 📝 API Documentation

### **Authentication**
```http
POST /api/login
Content-Type: application/json

{
    "email": "admin@attendance.com",
    "password": "Sudosu"
}
```

### **Employee Management**
```http
GET /api/employees
POST /api/employees
PUT /api/employees/{id}
DELETE /api/employees/{id}
```

### **Device Management**
```http
GET /api/devices
POST /api/devices
PUT /api/devices/{id}
POST /api/devices/{id}/sync
```

### **Attendance Management**
```http
GET /api/attendances
POST /api/attendances
POST /api/attendances/bulk-operations
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the GitHub repository
- Email: jeremiathomas2@gmail.com

## 🏆 Acknowledgments

- Laravel Framework
- Bootstrap
- Font Awesome
- Chart.js
- ZKTeco Device Integration

---

**Built with ❤️ by Jeremia Thomas**

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
