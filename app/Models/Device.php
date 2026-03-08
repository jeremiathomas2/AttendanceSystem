<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_name',
        'device_serial',
        'device_ip',
        'device_port',
        'device_type',
        'firmware_version',
        'communication_type',
        'location',
        'department',
        'is_active',
        'last_sync',
        'status',
        'max_users',
        'current_users',
        'attendance_buffer',
        'device_password',
        'encryption_key',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_sync' => 'datetime',
        'max_users' => 'integer',
        'current_users' => 'integer',
        'attendance_buffer' => 'integer',
    ];

    protected $hidden = [
        'device_password',
        'encryption_key',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'device_employees')
            ->withPivot('device_user_id', 'assigned_at')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('device_type', $type);
    }

    public function scopeByLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    public function getDeviceTypeLabelAttribute(): string
    {
        return match($this->device_type) {
            'fingerprint' => 'Fingerprint Terminal',
            'face_recognition' => 'Face Recognition Terminal',
            'multi_biometric' => 'Multi-Biometric Terminal',
            'rfid_only' => 'RFID Card Terminal',
            'mobile' => 'Mobile App',
            'web' => 'Web Portal',
            default => 'Unknown',
        };
    }

    public function getCommunicationTypeLabelAttribute(): string
    {
        return match($this->communication_type) {
            'tcp_ip' => 'TCP/IP',
            'wifi' => 'Wi-Fi',
            'usb' => 'USB',
            'bluetooth' => 'Bluetooth',
            '4g' => '4G Network',
            default => 'Unknown',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'online' => 'Online',
            'offline' => 'Offline',
            'maintenance' => 'Maintenance',
            'error' => 'Error',
            default => 'Unknown',
        };
    }

    public function getIsOnlineAttribute(): bool
    {
        if (!$this->last_sync) {
            return false;
        }

        $threshold = now()->subMinutes(5);
        return $this->last_sync->gt($threshold);
    }

    public function getStorageUsagePercentageAttribute(): int
    {
        if ($this->max_users == 0) {
            return 0;
        }

        return (int) (($this->current_users / $this->max_users) * 100);
    }

    public function getNeedsSyncAttribute(): bool
    {
        if (!$this->last_sync) {
            return true;
        }

        $syncInterval = config('attendance.sync_interval', 5); // minutes
        $threshold = now()->subMinutes($syncInterval);
        
        return $this->last_sync->lt($threshold);
    }

    public function updateSyncStatus(): bool
    {
        $this->update(['last_sync' => now()]);
        return true;
    }

    public function canAddMoreUsers(): bool
    {
        return $this->current_users < $this->max_users;
    }

    public function getAttendanceRecordsCount(): int
    {
        return $this->attendances()
            ->where('sync_status', 'pending')
            ->count();
    }
}
