<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Device;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::limit(20)->get();
        $devices = Device::where('status', 'online')->get();
        
        $verificationTypes = ['fingerprint', 'face', 'rfid', 'password'];
        
        // Generate attendance data for the last 30 days
        for ($day = 0; $day < 30; $day++) {
            $date = Carbon::now()->subDays($day);
            
            // Skip weekends (Saturday, Sunday)
            if ($date->isWeekend()) {
                continue;
            }
            
            foreach ($employees as $employee) {
                // Randomly decide if employee came to work (90% chance)
                if (rand(1, 100) > 90) {
                    continue;
                }
                
                // Generate check-in time (between 7:00 AM and 9:30 AM)
                $checkInHour = rand(7, 9);
                $checkInMinute = $checkInHour == 9 ? rand(0, 30) : rand(0, 59);
                $checkInTime = $date->copy()->setTime($checkInHour, $checkInMinute, rand(0, 59));
                
                // Generate check-out time (between 4:00 PM and 8:00 PM)
                $checkOutHour = rand(16, 20);
                $checkOutMinute = rand(0, 59);
                $checkOutTime = $date->copy()->setTime($checkOutHour, $checkOutMinute, rand(0, 59));
                
                // Random device for check-in
                $checkInDevice = $devices->random();
                $checkOutDevice = $devices->random();
                
                // Random verification type
                $checkInVerification = $verificationTypes[array_rand($verificationTypes)];
                $checkOutVerification = $verificationTypes[array_rand($verificationTypes)];
                
                // Create check-in record
                Attendance::create([
                    'employee_id' => $employee->id,
                    'device_id' => $checkInDevice->id,
                    'punch_time' => $checkInTime,
                    'punch_type' => 'check_in',
                    'verification_type' => $checkInVerification,
                    'location' => $checkInDevice->location,
                    'device_serial' => $checkInDevice->device_serial,
                    'ip_address' => $checkInDevice->device_ip,
                    'latitude' => $this->generateRandomLatitude(),
                    'longitude' => $this->generateRandomLongitude(),
                    'is_exception' => $checkInTime->hour > 9 || ($checkInTime->hour == 9 && $checkInTime->minute > 15),
                    'exception_reason' => $checkInTime->hour > 9 || ($checkInTime->hour == 9 && $checkInTime->minute > 15) ? 'Late Arrival' : null,
                    'created_at' => $checkInTime,
                    'updated_at' => $checkInTime,
                ]);
                
                // Create check-out record (if check-out time is after check-in)
                if ($checkOutTime->gt($checkInTime)) {
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'device_id' => $checkOutDevice->id,
                        'punch_time' => $checkOutTime,
                        'punch_type' => 'check_out',
                        'verification_type' => $checkOutVerification,
                        'location' => $checkOutDevice->location,
                        'device_serial' => $checkOutDevice->device_serial,
                        'ip_address' => $checkOutDevice->device_ip,
                        'latitude' => $this->generateRandomLatitude(),
                        'longitude' => $this->generateRandomLongitude(),
                        'is_exception' => $checkOutTime->hour < 17 || ($checkOutTime->hour == 17 && $checkOutTime->minute < 0),
                        'exception_reason' => $checkOutTime->hour < 17 || ($checkOutTime->hour == 17 && $checkOutTime->minute < 0) ? 'Early Checkout' : null,
                        'created_at' => $checkOutTime,
                        'updated_at' => $checkOutTime,
                    ]);
                }
                
                // Randomly add some overtime records (10% chance)
                if (rand(1, 100) <= 10) {
                    $overtimeStart = $checkOutTime->copy()->addMinutes(rand(15, 60));
                    $overtimeEnd = $overtimeStart->copy()->addHours(rand(1, 4));
                    
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'device_id' => $checkOutDevice->id,
                        'punch_time' => $overtimeStart,
                        'punch_type' => 'overtime_start',
                        'verification_type' => $checkOutVerification,
                        'location' => $checkOutDevice->location,
                        'device_serial' => $checkOutDevice->device_serial,
                        'ip_address' => $checkOutDevice->device_ip,
                        'latitude' => $this->generateRandomLatitude(),
                        'longitude' => $this->generateRandomLongitude(),
                        'is_exception' => false,
                        'created_at' => $overtimeStart,
                        'updated_at' => $overtimeStart,
                    ]);
                    
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'device_id' => $checkOutDevice->id,
                        'punch_time' => $overtimeEnd,
                        'punch_type' => 'overtime_end',
                        'verification_type' => $checkOutVerification,
                        'location' => $checkOutDevice->location,
                        'device_serial' => $checkOutDevice->device_serial,
                        'ip_address' => $checkOutDevice->device_ip,
                        'latitude' => $this->generateRandomLatitude(),
                        'longitude' => $this->generateRandomLongitude(),
                        'is_exception' => false,
                        'created_at' => $overtimeEnd,
                        'updated_at' => $overtimeEnd,
                    ]);
                }
            }
        }
        
        // Generate some today's attendance records for live demonstration
        $today = Carbon::today();
        foreach ($employees->take(10) as $employee) {
            $checkInTime = $today->copy()->setTime(rand(7, 9), rand(0, 59), rand(0, 59));
            $device = $devices->random();
            $verification = $verificationTypes[array_rand($verificationTypes)];
            
            Attendance::create([
                'employee_id' => $employee->id,
                'device_id' => $device->id,
                'punch_time' => $checkInTime,
                'punch_type' => 'check_in',
                'verification_type' => $verification,
                'location' => $device->location,
                'device_serial' => $device->device_serial,
                'ip_address' => $device->device_ip,
                'latitude' => $this->generateRandomLatitude(),
                'longitude' => $this->generateRandomLongitude(),
                'is_exception' => $checkInTime->hour > 9 || ($checkInTime->hour == 9 && $checkInTime->minute > 15),
                'exception_reason' => $checkInTime->hour > 9 || ($checkInTime->hour == 9 && $checkInTime->minute > 15) ? 'Late Arrival' : null,
                'created_at' => $checkInTime,
                'updated_at' => $checkInTime,
            ]);
            
            // Some employees have already checked out
            if (rand(1, 100) <= 60) {
                $checkOutTime = $today->copy()->setTime(rand(16, 18), rand(0, 59), rand(0, 59));
                
                Attendance::create([
                    'employee_id' => $employee->id,
                    'device_id' => $device->id,
                    'punch_time' => $checkOutTime,
                    'punch_type' => 'check_out',
                    'verification_type' => $verification,
                    'location' => $device->location,
                    'device_serial' => $device->device_serial,
                    'ip_address' => $device->device_ip,
                    'latitude' => $this->generateRandomLatitude(),
                    'longitude' => $this->generateRandomLongitude(),
                    'is_exception' => $checkOutTime->hour < 17 || ($checkOutTime->hour == 17 && $checkOutTime->minute < 0),
                    'exception_reason' => $checkOutTime->hour < 17 || ($checkOutTime->hour == 17 && $checkOutTime->minute < 0) ? 'Early Checkout' : null,
                    'created_at' => $checkOutTime,
                    'updated_at' => $checkOutTime,
                ]);
            }
        }

        $totalRecords = Attendance::count();
        $this->command->info("Attendance records seeded successfully! Created {$totalRecords} attendance records.");
    }
    
    /**
     * Generate random latitude (roughly around a typical office location)
     */
    private function generateRandomLatitude(): float
    {
        return 40.7128 + (rand(-1000, 1000) / 10000);
    }
    
    /**
     * Generate random longitude (roughly around a typical office location)
     */
    private function generateRandomLongitude(): float
    {
        return -74.0060 + (rand(-1000, 1000) / 10000);
    }
}
