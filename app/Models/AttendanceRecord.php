<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    use BelongsToTenant;

    public const STATUSES = [
        'present' => 'Present',
        'absent' => 'Absent',
        'half_day' => 'Half day',
        'paid_leave' => 'Paid leave',
        'unpaid_leave' => 'Unpaid leave',
    ];

    protected $fillable = [
        'tenant_id', 'employee_id', 'work_date', 'status', 'overtime_hours', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'overtime_hours' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}