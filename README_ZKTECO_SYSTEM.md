# ZKTeco-Compatible Time Attendance Management System

A comprehensive Laravel-based time attendance management system that replicates and extends ZKTeco biometric time attendance functionality with modern web-based management capabilities.

## 🎯 System Overview

This system provides a complete time attendance solution comparable to ZKTeco devices with the following key features:

### Core Features (ZKTeco Equivalent)
- ✅ **Multi-Biometric Authentication**: Fingerprint, Face Recognition, RFID Card, Password
- ✅ **Real-time Attendance Monitoring**: Live tracking of employee check-ins/outs
- ✅ **Device Management**: Support for multiple ZKTeco-compatible devices
- ✅ **Advanced Reporting**: SSR, Daily, Weekly, Monthly, Custom reports
- ✅ **Employee Management**: Complete employee lifecycle management
- ✅ **Department-wise Tracking**: Organized attendance by departments
- ✅ **Exception Handling**: Late arrivals, early checkouts, absences
- ✅ **Data Synchronization**: Real-time device-to-server sync

### Enhanced Features (Beyond ZKTeco)
- 🚀 **Modern Web Dashboard**: Real-time analytics and monitoring
- 🚀 **RESTful API**: Complete API for device integration
- 🚀 **Mobile Responsive**: Works on all device sizes
- 🚀 **Advanced Analytics**: Charts, trends, and insights
- 🚀 **Integration Ready**: HR and Payroll system integration
- 🚀 **Cloud Storage**: Secure cloud-based data management
- 🚀 **Notification System**: Real-time alerts and notifications

## 🏗️ System Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   ZKTeco       │    │   ZKTeco       │    │   Mobile/Web    │
│   Device 1     │    │   Device 2     │    │   App           │
└─────────┬───────┘    └─────────┬───────┘    └─────────┬───────┘
          │                      │                      │
          └──────────────────────┼──────────────────────┘
                                 │
                    ┌─────────────▼─────────────┐
                    │   Laravel Backend API     │
                    │   (Device Integration)   │
                    └─────────────┬─────────────┘
                                 │
                    ┌─────────────▼─────────────┐
                    │   MySQL/SQLite Database   │
                    │   (Attendance Data)      │
                    └─────────────┬─────────────┘
                                 │
                    ┌─────────────▼─────────────┐
                    │   Web Dashboard          │
                    │   (Management UI)        │
                    └───────────────────────────┘
```

## 📋 Database Schema

### Employees Table
- Employee information and biometric templates
- Supports fingerprint, face, and RFID data
- Department and position management

### Devices Table  
- ZKTeco device registration and management
- Communication settings and status monitoring
- Support for multiple device types

### Attendances Table
- Complete attendance records with timestamps
- Verification method tracking
- Exception and anomaly detection

### Device-Employees Pivot Table
- Device-to-employee assignments
- User ID mapping for devices

## 🔌 API Endpoints

### Device Management
```http
POST   /api/v1/devices/register          # Register new device
POST   /api/v1/devices/heartbeat         # Device heartbeat
POST   /api/v1/devices/sync-users        # Sync users to device
POST   /api/v1/devices/push-attendance  # Push attendance data
GET    /api/v1/devices/info             # Get device info
```

### Employee Management
```http
GET    /api/v1/employees               # List employees
POST   /api/v1/employees               # Create employee
GET    /api/v1/employees/{id}          # Get employee details
PUT    /api/v1/employees/{id}          # Update employee
DELETE /api/v1/employees/{id}          # Delete employee
POST   /api/v1/employees/{id}/enroll-biometric # Enroll biometric
```

### Attendance Management
```http
GET    /api/v1/attendances             # List attendances
POST   /api/v1/attendances             # Create attendance
GET    /api/v1/attendances/today       # Today's attendances
GET    /api/v1/attendances/report      # Generate reports
GET    /api/v1/attendances/summary     # Attendance summary
```

### Real-time Monitoring
```http
GET    /api/v1/monitoring/live-attendance  # Live attendance feed
GET    /api/v1/monitoring/device-status     # Device status
GET    /api/v1/monitoring/dashboard-stats   # Dashboard statistics
```

## 🎛️ Supported ZKTeco Devices

### Fingerprint Terminals
- ZKCO K20, K40, MA300, MB160, K14, K21
- Support for up to 10 fingerprint templates per user
- 1:1 and 1:N verification modes

### Face Recognition Terminals  
- ZKCO FaceDepot 7B, 5B, MB20
- SenseFace T1, T2 series
- Anti-spoofing technology
- Up to 3 face templates per user

### Multi-Biometric Terminals
- ZKCO MB360, MB460, MB560
- UHR200, SenseFP M2
- Combined fingerprint + face + RFID

### RFID-Only Terminals
- ZKCO SC405, SC700, KR500M
- Support for Wiegand formats
- Multiple card types supported

## 📊 Reporting System

### Standard Reports
- **Daily Attendance**: Individual daily records
- **Weekly Summary**: Week-wise attendance analysis
- **Monthly Reports**: Monthly attendance statistics
- **SSR Reports**: Standard shift reports
- **Exception Reports**: Late, early, absent tracking

### Advanced Analytics
- **Trend Analysis**: Attendance patterns over time
- **Department Analytics**: Department-wise statistics
- **Device Performance**: Device utilization reports
- **Employee Analytics**: Individual attendance patterns

### Export Formats
- PDF reports with company branding
- Excel spreadsheets for data analysis
- CSV format for integration
- Custom report templates

## 🔧 Configuration

### System Settings
```php
// config/attendance.php

'work_start_time' => '09:00:00',
'work_end_time' => '17:00:00',
'grace_period' => 15, // minutes for late arrival

'fingerprint' => [
    'min_quality' => 70,
    'max_templates_per_user' => 10,
],

'face_recognition' => [
    'min_confidence' => 0.85,
    'anti_spoofing' => true,
],
```

### Device Communication
- Default port: 4370 (ZKTeco standard)
- Connection timeout: 30 seconds
- Auto-sync interval: 5 minutes
- Retry mechanism: 3 attempts

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2+ with required extensions
- MySQL/PostgreSQL/SQLite database
- Web server (Apache/Nginx)
- Composer package manager

### Installation Steps

1. **Clone the Repository**
```bash
git clone <repository-url>
cd mychurch
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
php artisan migrate
php artisan db:seed
```

5. **Start Development Server**
```bash
php artisan serve
```

6. **Access Dashboard**
```
http://localhost:8000/dashboard
```

## 🔌 Device Integration

### ZKTeco Device Setup

1. **Network Configuration**
   - Assign static IP to device
   - Configure gateway and DNS
   - Ensure network connectivity

2. **Device Registration**
```bash
curl -X POST http://your-server/api/v1/devices/register \
  -H "Content-Type: application/json" \
  -d '{
    "device_serial": "ZK123456789",
    "device_name": "Main Entrance",
    "device_ip": "192.168.1.100",
    "device_type": "multi_biometric",
    "location": "Main Office"
  }'
```

3. **User Synchronization**
```bash
curl -X POST http://your-server/api/v1/devices/sync-users \
  -H "Content-Type: application/json" \
  -d '{
    "device_serial": "ZK123456789",
    "users": [
      {
        "employee_id": "EMP001",
        "device_user_id": "1",
        "action": "add"
      }
    ]
  }'
```

4. **Attendance Data Push**
```bash
curl -X POST http://your-server/api/v1/devices/push-attendance \
  -H "Content-Type: application/json" \
  -d '{
    "device_serial": "ZK123456789",
    "attendances": [
      {
        "employee_id": "EMP001",
        "punch_time": "2024-02-26 09:00:00",
        "punch_type": "check_in",
        "verification_type": "fingerprint"
      }
    ]
  }'
```

## 🎯 Key Advantages Over ZKTeco

### Traditional ZKTeco Limitations
- ❌ Desktop-only management software
- ❌ Limited reporting capabilities
- ❌ No real-time web monitoring
- ❌ Complex backup procedures
- ❌ Limited integration options

### Our System Advantages
- ✅ **Web-based Management**: Access from anywhere
- ✅ **Real-time Monitoring**: Live attendance tracking
- ✅ **Advanced Analytics**: Comprehensive reporting
- ✅ **Mobile Responsive**: Works on all devices
- ✅ **API-First**: Easy integration
- ✅ **Cloud Ready**: Modern infrastructure
- ✅ **Scalable**: Supports unlimited devices
- ✅ **Secure**: Modern security practices

## 🔒 Security Features

### Data Protection
- Encrypted biometric templates
- Secure API communication
- Role-based access control
- Audit trail logging

### Authentication
- Multi-factor authentication options
- Session management
- API key authentication
- Device authentication

## 📱 Mobile App Integration

### Features
- Mobile check-in/check-out
- GPS location tracking
- Push notifications
- Offline mode support

### API Usage
```javascript
// Mobile check-in
POST /api/v1/attendances
{
  "employee_id": "EMP001",
  "punch_type": "check_in",
  "verification_type": "mobile",
  "latitude": 40.7128,
  "longitude": -74.0060,
  "location": "Remote Office"
}
```

## 🔄 Integration Capabilities

### HR Systems
- Employee data synchronization
- Department management
- Leave and holiday integration

### Payroll Systems
- Attendance data export
- Work hours calculation
- Overtime tracking

### Third-party Systems
- RESTful API for custom integration
- Webhook support for real-time updates
- CSV/XML export capabilities

## 📞 Support & Maintenance

### Monitoring
- Device health monitoring
- System performance tracking
- Automated backup systems
- Error notification system

### Maintenance
- Regular security updates
- Performance optimization
- Database maintenance
- Feature enhancements

## 🚀 Future Roadmap

### Phase 1 (Current)
- ✅ Basic attendance management
- ✅ Device integration
- ✅ Web dashboard
- ✅ API endpoints

### Phase 2 (Next 3 months)
- 🔄 Mobile application
- 🔄 Advanced analytics
- 🔄 AI-powered insights
- 🔄 Voice recognition

### Phase 3 (Next 6 months)
- 📋 Payroll integration
- 📋 Leave management
- 📋 Shift scheduling
- 📋 Geofencing

## 📄 Licensing

This system is developed as an alternative to ZKTeco time attendance solutions with enhanced features and modern web capabilities.

---

**🎉 Ready to transform your time attendance management?**

This system provides everything ZKTeco offers and much more, with modern web-based management, real-time monitoring, and unlimited scalability. Perfect for organizations looking to upgrade from traditional biometric systems to a comprehensive attendance management solution.
