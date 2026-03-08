<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'department',
        'position',
        'hire_date',
        'status',
        'fingerprint_template',
        'face_template',
        'rfid_card',
        'password',
        'device_user_id',
        'is_active',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'is_active' => 'boolean',
        'fingerprint_template' => 'array',
        'face_template' => 'array',
    ];

    protected $hidden = [
        'password',
        'fingerprint_template',
        'face_template',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function devices(): BelongsToMany
    {
        return $this->belongsToMany(Device::class, 'device_employees')
            ->withPivot('device_user_id', 'assigned_at')
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getTodayAttendanceAttribute()
    {
        return $this->attendances()
            ->whereDate('punch_time', today())
            ->orderBy('punch_time')
            ->get();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    public function getAttendanceStatusAttribute(): string
    {
        $todayAttendance = $this->today_attendance;
        
        if ($todayAttendance->isEmpty()) {
            return 'Absent';
        }

        $firstPunch = $todayAttendance->first();
        $lastPunch = $todayAttendance->last();

        if ($firstPunch->punch_type === 'check_in' && !$lastPunch || $lastPunch->punch_type === 'check_in') {
            return 'Present';
        }

        if ($lastPunch->punch_type === 'check_out') {
            return 'Checked Out';
        }

        return 'Unknown';
    }

    public function getTotalWorkHoursTodayAttribute(): float
    {
        $attendances = $this->today_attendance;
        $totalHours = 0;

        for ($i = 0; $i < $attendances->count(); $i += 2) {
            $checkIn = $attendances->get($i);
            $checkOut = $attendances->get($i + 1);

            if ($checkIn && $checkOut && $checkIn->punch_type === 'check_in' && $checkOut->punch_type === 'check_out') {
                $totalHours += $checkIn->punch_time->diffInHours($checkOut->punch_time);
            }
        }

        return $totalHours;
    }
}
