<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use BelongsToTenant;

    public const CATEGORIES = [
        'payroll' => 'Payroll',
        'rent' => 'Rent',
        'utilities' => 'Utilities',
        'maintenance' => 'Maintenance',
        'supplies' => 'Supplies',
        'transport' => 'Transport',
        'other' => 'Other',
    ];

    protected $fillable = [
        'tenant_id', 'unit_id', 'category', 'amount', 'expense_date',
        'description', 'reference', 'payroll_run_id', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}