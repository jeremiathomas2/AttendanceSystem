<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Device;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some employees and devices for sample data
        $employees = Employee::limit(10)->get();
        $devices = Device::limit(5)->get();
        
        if ($employees->isEmpty() || $devices->isEmpty()) {
            $this->command->info('No employees or devices found. Skipping DashboardSampleSeeder.');
            return;
        }

        // Create sample attendance records for today
        $today = Carbon::today();
        
        foreach ($employees as $index => $employee) {
            // Check-in records (morning)
            $checkInTime = $today->copy()->setTime(
                rand(7, 9), // 7-9 AM
                rand(0, 59), // random minutes
                rand(0, 59)  // random seconds
            );
            
            Attendance::create([
                'employee_id' => $employee->id,
                'device_id' => $devices->random()->id,
                'punch_time' => $checkInTime,
                'punch_type' => 'check_in',
                'verification_type' => ['fingerprint', 'face', 'rfid', 'password'][array_rand(['fingerprint', 'face', 'rfid', 'password'])],
                'location' => $devices->random()->location,
                'device_serial' => $devices->random()->device_serial,
                'ip_address' => $devices->random()->device_ip,
                'latitude' => 40.7128 + (rand(-100, 100) / 10000),
                'longitude' => -74.0060 + (rand(-100, 100) / 10000),
                'is_exception' => $checkInTime->hour > 9 || ($checkInTime->hour == 9 && $checkInTime->minute > 15),
                'exception_reason' => $checkInTime->hour > 9 || ($checkInTime->hour == 9 && $checkInTime->minute > 15) ? 'Late Arrival' : null,
                'created_at' => $checkInTime,
                'updated_at' => $checkInTime,
            ]);

            // Check-out records (afternoon)
            if (rand(1, 10) > 3) { // 70% chance of having check-out
                $checkOutTime = $today->copy()->setTime(
                    rand(16, 19), // 4-7 PM
                    rand(0, 59), // random minutes
                    rand(0, 59)  // random seconds
                );
                
                Attendance::create([
                    'employee_id' => $employee->id,
                    'device_id' => $devices->random()->id,
                    'punch_time' => $checkOutTime,
                    'punch_type' => 'check_out',
                    'verification_type' => ['fingerprint', 'face', 'rfid', 'password'][array_rand(['fingerprint', 'face', 'rfid', 'password'])],
                    'location' => $devices->random()->location,
                    'device_serial' => $devices->random()->device_serial,
                    'ip_address' => $devices->random()->device_ip,
                    'latitude' => 40.7128 + (rand(-100, 100) / 10000),
                    'longitude' => -74.0060 + (rand(-100, 100) / 10000),
                    'is_exception' => $checkOutTime->hour < 17 || ($checkOutTime->hour == 17 && $checkOutTime->minute < 0),
                    'exception_reason' => $checkOutTime->hour < 17 || ($checkOutTime->hour == 17 && $checkOutTime->minute < 0) ? 'Early Checkout' : null,
                    'created_at' => $checkOutTime,
                    'updated_at' => $checkOutTime,
                ]);
            }
        }

        // Create some records for yesterday
        $yesterday = Carbon::yesterday();
        foreach ($employees->take(5) as $employee) {
            $checkInTime = $yesterday->copy()->setTime(8, 30, 0);
            $checkOutTime = $yesterday->copy()->setTime(17, 30, 0);
            
            Attendance::create([
                'employee_id' => $employee->id,
                'device_id' => $devices->random()->id,
                'punch_time' => $checkInTime,
                'punch_type' => 'check_in',
                'verification_type' => 'fingerprint',
                'location' => $devices->random()->location,
                'device_serial' => $devices->random()->device_serial,
                'ip_address' => $devices->random()->device_ip,
                'latitude' => 40.7128 + (rand(-100, 100) / 10000),
                'longitude' => -74.0060 + (rand(-100, 100) / 10000),
                'is_exception' => false,
                'created_at' => $checkInTime,
                'updated_at' => $checkInTime,
            ]);
            
            Attendance::create([
                'employee_id' => $employee->id,
                'device_id' => $devices->random()->id,
                'punch_time' => $checkOutTime,
                'punch_type' => 'check_out',
                'verification_type' => 'face',
                'location' => $devices->random()->location,
                'device_serial' => $devices->random()->device_serial,
                'ip_address' => $devices->random()->device_ip,
                'latitude' => 40.7128 + (rand(-100, 100) / 10000),
                'longitude' => -74.0060 + (rand(-100, 100) / 10000),
                'is_exception' => false,
                'created_at' => $checkOutTime,
                'updated_at' => $checkOutTime,
            ]);
        }

        $this->command->info('Dashboard sample data seeded successfully!');
        $this->command->info('Created attendance records for dashboard display.');
    }
}
