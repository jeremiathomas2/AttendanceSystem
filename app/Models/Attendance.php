<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'device_id',
        'punch_time',
        'punch_type',
        'verification_type',
        'device_ip',
        'location',
        'latitude',
        'longitude',
        'work_code',
        'exception_type',
        'processed',
        'sync_status',
    ];

    protected $casts = [
        'punch_time' => 'datetime',
        'processed' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('punch_time', today());
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('punch_time', [$startDate, $endDate]);
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->whereHas('employee', function ($q) use ($department) {
            $q->where('department', $department);
        });
    }

    public function scopeUnprocessed($query)
    {
        return $query->where('processed', false);
    }

    public function scopeByVerificationType($query, $type)
    {
        return $query->where('verification_type', $type);
    }

    public function getFormattedPunchTimeAttribute(): string
    {
        return $this->punch_time->format('Y-m-d H:i:s');
    }

    public function getVerificationTypeLabelAttribute(): string
    {
        return match($this->verification_type) {
            'fingerprint' => 'Fingerprint',
            'face' => 'Face Recognition',
            'rfid' => 'RFID Card',
            'password' => 'Password',
            default => 'Unknown',
        };
    }

    public function getPunchTypeLabelAttribute(): string
    {
        return match($this->punch_type) {
            'check_in' => 'Check In',
            'check_out' => 'Check Out',
            'break_in' => 'Break In',
            'break_out' => 'Break Out',
            'overtime_in' => 'Overtime In',
            'overtime_out' => 'Overtime Out',
            default => 'Unknown',
        };
    }

    public function getIsLateAttribute(): bool
    {
        if ($this->punch_type !== 'check_in') {
            return false;
        }

        $workStartTime = config('attendance.work_start_time', '09:00:00');
        $punchTime = $this->punch_time->format('H:i:s');
        
        return $punchTime > $workStartTime;
    }

    public function getIsEarlyCheckoutAttribute(): bool
    {
        if ($this->punch_type !== 'check_out') {
            return false;
        }

        $workEndTime = config('attendance.work_end_time', '17:00:00');
        $punchTime = $this->punch_time->format('H:i:s');
        
        return $punchTime < $workEndTime;
    }
}
