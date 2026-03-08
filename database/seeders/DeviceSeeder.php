<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $devices = [
            [
                'device_serial' => 'ZK123456789',
                'device_name' => 'Main Entrance Terminal',
                'device_ip' => '192.168.1.100',
                'device_type' => 'multi_biometric',
                'location' => 'Main Entrance',
                'status' => 'online',
                'last_heartbeat' => now(),
                'firmware_version' => 'v1.2.3',
                'model' => 'MB560',
                'max_users' => 5000,
                'current_users' => 125,
                'configuration' => json_encode([
                    'work_start_time' => '09:00:00',
                    'work_end_time' => '17:00:00',
                    'grace_period' => 15,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                ]),
            ],
            [
                'device_serial' => 'ZK987654321',
                'device_name' => 'Server Room Terminal',
                'device_ip' => '192.168.1.101',
                'device_type' => 'fingerprint',
                'location' => 'Server Room',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(5),
                'firmware_version' => 'v1.1.8',
                'model' => 'MA300',
                'max_users' => 3000,
                'current_users' => 45,
                'configuration' => json_encode([
                    'work_start_time' => '08:00:00',
                    'work_end_time' => '16:00:00',
                    'grace_period' => 10,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                ]),
            ],
            [
                'device_serial' => 'ZK456789123',
                'device_name' => 'Parking Gate Terminal',
                'device_ip' => '192.168.1.102',
                'device_type' => 'rfid',
                'location' => 'Parking Area',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(2),
                'firmware_version' => 'v2.0.1',
                'model' => 'SC700',
                'max_users' => 10000,
                'current_users' => 200,
                'configuration' => json_encode([
                    'work_start_time' => '07:00:00',
                    'work_end_time' => '19:00:00',
                    'grace_period' => 30,
                    'auto_sync' => true,
                    'sync_interval' => 180,
                ]),
            ],
            [
                'device_serial' => 'ZK789123456',
                'device_name' => 'Executive Floor Terminal',
                'device_ip' => '192.168.1.103',
                'device_type' => 'face_recognition',
                'location' => 'Executive Floor',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(1),
                'firmware_version' => 'v3.1.2',
                'model' => 'FaceDepot 7B',
                'max_users' => 2000,
                'current_users' => 25,
                'configuration' => json_encode([
                    'work_start_time' => '09:00:00',
                    'work_end_time' => '17:00:00',
                    'grace_period' => 15,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                    'face_recognition_threshold' => 0.85,
                ]),
            ],
            [
                'device_serial' => 'ZK321654987',
                'device_name' => 'Cafeteria Terminal',
                'device_ip' => '192.168.1.104',
                'device_type' => 'multi_biometric',
                'location' => 'Cafeteria',
                'status' => 'offline',
                'last_heartbeat' => now()->subHours(2),
                'firmware_version' => 'v1.2.0',
                'model' => 'MB360',
                'max_users' => 3000,
                'current_users' => 80,
                'configuration' => json_encode([
                    'work_start_time' => '06:00:00',
                    'work_end_time' => '22:00:00',
                    'grace_period' => 15,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                ]),
            ],
            [
                'device_serial' => 'ZK654987321',
                'device_name' => 'Warehouse Terminal',
                'device_ip' => '192.168.1.105',
                'device_type' => 'fingerprint',
                'location' => 'Warehouse',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(10),
                'firmware_version' => 'v1.1.5',
                'model' => 'K40',
                'max_users' => 1000,
                'current_users' => 60,
                'configuration' => json_encode([
                    'work_start_time' => '08:00:00',
                    'work_end_time' => '16:00:00',
                    'grace_period' => 20,
                    'auto_sync' => true,
                    'sync_interval' => 240,
                ]),
            ],
            [
                'device_serial' => 'ZK147258369',
                'device_name' => 'Reception Terminal',
                'device_ip' => '192.168.1.106',
                'device_type' => 'multi_biometric',
                'location' => 'Main Reception',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(3),
                'firmware_version' => 'v2.1.0',
                'model' => 'MB460',
                'max_users' => 4000,
                'current_users' => 150,
                'configuration' => json_encode([
                    'work_start_time' => '09:00:00',
                    'work_end_time' => '17:00:00',
                    'grace_period' => 15,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                ]),
            ],
            [
                'device_serial' => 'ZK852963741',
                'device_name' => 'Training Room Terminal',
                'device_ip' => '192.168.1.107',
                'device_type' => 'rfid',
                'location' => 'Training Room',
                'status' => 'maintenance',
                'last_heartbeat' => now()->subHours(6),
                'firmware_version' => 'v1.0.8',
                'model' => 'SC405',
                'max_users' => 500,
                'current_users' => 30,
                'configuration' => json_encode([
                    'work_start_time' => '09:00:00',
                    'work_end_time' => '17:00:00',
                    'grace_period' => 15,
                    'auto_sync' => false,
                    'sync_interval' => 600,
                ]),
            ],
        ];

        foreach ($devices as $device) {
            Device::create(array_merge($device, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $this->command->info('Devices seeded successfully! Created ' . count($devices) . ' devices.');
    }
}
