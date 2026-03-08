<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Information Technology',
            'Human Resources',
            'Finance & Accounting',
            'Operations',
            'Sales & Marketing',
            'Customer Service',
            'Administration',
            'Security',
            'Maintenance',
            'Quality Assurance'
        ];

        $positions = [
            'Software Developer',
            'System Administrator',
            'HR Manager',
            'Accountant',
            'Operations Manager',
            'Sales Executive',
            'Customer Service Representative',
            'Administrative Assistant',
            'Security Officer',
            'Maintenance Technician',
            'Quality Assurance Analyst',
            'Project Manager',
            'Business Analyst',
            'Network Engineer',
            'Database Administrator',
            'Financial Analyst',
            'Marketing Manager',
            'Team Lead',
            'Senior Developer',
            'Junior Developer'
        ];

        $firstNames = [
            'John', 'Jane', 'Michael', 'Sarah', 'David', 'Emily', 'Robert', 'Lisa',
            'James', 'Mary', 'William', 'Patricia', 'Richard', 'Jennifer', 'Charles',
            'Linda', 'Joseph', 'Barbara', 'Thomas', 'Susan', 'Christopher', 'Jessica',
            'Daniel', 'Karen', 'Matthew', 'Nancy', 'Anthony', 'Lisa', 'Mark', 'Betty'
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller',
            'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez',
            'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin',
            'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark',
            'Ramirez', 'Lewis', 'Robinson'
        ];

        // Create 50 sample employees
        for ($i = 1; $i <= 50; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $department = $departments[array_rand($departments)];
            $position = $positions[array_rand($positions)];
            
            $employeeId = 'EMP' . str_pad($i + 1000, 4, '0', STR_PAD_LEFT);
            $email = strtolower($firstName . '.' . $lastName . ($i + 1000) . '@company.com');
            $phone = '+1' . rand(200, 999) . rand(200, 999) . rand(1000, 9999);
            
            // Random hire date within the last 5 years
            $hireDate = now()->subDays(rand(30, 1825));
            
            // Random salary based on position
            $salary = match(true) {
                str_contains($position, 'Manager') => rand(70000, 120000),
                str_contains($position, 'Senior') || str_contains($position, 'Lead') => rand(60000, 90000),
                str_contains($position, 'Developer') || str_contains($position, 'Engineer') => rand(50000, 85000),
                str_contains($position, 'Analyst') => rand(45000, 75000),
                default => rand(35000, 60000)
            };

            Employee::create([
                'employee_id' => $employeeId,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'department' => $department,
                'position' => $position,
                'salary' => $salary,
                'hire_date' => $hireDate,
                'employment_status' => 'active',
                'work_schedule' => 'regular',
                'fingerprint_template' => null,
                'face_template' => null,
                'rfid_card' => 'RFID' . str_pad($i + 1000, 8, '0', STR_PAD_LEFT),
                'device_user_id' => $i + 1000,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create some specific employees for testing
        $testEmployees = [
            [
                'employee_id' => 'EMP2001',
                'first_name' => 'Alice',
                'last_name' => 'Johnson',
                'email' => 'alice.johnson@company.com',
                'phone' => '+12345678901',
                'department' => 'Information Technology',
                'position' => 'Senior Software Developer',
                'salary' => 85000,
                'hire_date' => now()->subYears(3),
                'employment_status' => 'active',
                'work_schedule' => 'regular',
                'rfid_card' => 'RFID20000001',
                'device_user_id' => 2001,
            ],
            [
                'employee_id' => 'EMP2002',
                'first_name' => 'Bob',
                'last_name' => 'Smith',
                'email' => 'bob.smith@company.com',
                'phone' => '+12345678902',
                'department' => 'Human Resources',
                'position' => 'HR Manager',
                'salary' => 75000,
                'hire_date' => now()->subYears(5),
                'employment_status' => 'active',
                'work_schedule' => 'regular',
                'rfid_card' => 'RFID20000002',
                'device_user_id' => 2002,
            ],
            [
                'employee_id' => 'EMP2003',
                'first_name' => 'Carol',
                'last_name' => 'Williams',
                'email' => 'carol.williams@company.com',
                'phone' => '+12345678903',
                'department' => 'Finance & Accounting',
                'position' => 'Senior Accountant',
                'salary' => 70000,
                'hire_date' => now()->subYears(4),
                'employment_status' => 'active',
                'work_schedule' => 'regular',
                'rfid_card' => 'RFID20000003',
                'device_user_id' => 2003,
            ],
            [
                'employee_id' => 'EMP2004',
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@company.com',
                'phone' => '+12345678904',
                'department' => 'Operations',
                'position' => 'Operations Manager',
                'salary' => 80000,
                'hire_date' => now()->subYears(6),
                'employment_status' => 'active',
                'work_schedule' => 'regular',
                'rfid_card' => 'RFID20000004',
                'device_user_id' => 2004,
            ],
            [
                'employee_id' => 'EMP2005',
                'first_name' => 'Emma',
                'last_name' => 'Davis',
                'email' => 'emma.davis@company.com',
                'phone' => '+12345678905',
                'department' => 'Sales & Marketing',
                'position' => 'Sales Executive',
                'salary' => 55000,
                'hire_date' => now()->subYears(2),
                'employment_status' => 'active',
                'work_schedule' => 'flexible',
                'rfid_card' => 'RFID20000005',
                'device_user_id' => 2005,
            ],
        ];

        foreach ($testEmployees as $employee) {
            Employee::create(array_merge($employee, [
                'fingerprint_template' => null,
                'face_template' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $this->command->info('Employees seeded successfully! Created ' . (50 + count($testEmployees)) . ' employees.');
    }
}
