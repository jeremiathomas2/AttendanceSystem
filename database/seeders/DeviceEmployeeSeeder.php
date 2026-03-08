<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\Employee;

class DeviceEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $devices = Device::all();
        $employees = Employee::all();
        
        foreach ($devices as $device) {
            // Assign random employees to each device
            // Some devices should have more employees based on location
            $employeeCount = match($device->location) {
                'Main Entrance' => rand(30, 50),
                'Main Reception' => rand(25, 40),
                'Parking Area' => rand(40, 55),
                'Executive Floor' => rand(10, 20),
                'Server Room' => rand(5, 15),
                'Cafeteria' => rand(20, 35),
                'Warehouse' => rand(15, 30),
                'Training Room' => rand(5, 15),
                default => rand(10, 25),
            };
            
            // Get random employees for this device
            $deviceEmployees = $employees->random(min($employeeCount, $employees->count()));
            
            foreach ($deviceEmployees as $index => $employee) {
                // Create device-employee relationship
                $device->employees()->attach($employee->id, [
                    'device_user_id' => $device->device_serial . '_' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                    'enrollment_date' => now()->subDays(rand(1, 365)),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Device-Employee relationships seeded successfully!');
    }
}
