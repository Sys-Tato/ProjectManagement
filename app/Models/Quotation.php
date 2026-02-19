<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_name',
        'customer_email',
        'quotation_number',
        'total_amount',
        'status',
        'description',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getTotalPaymentsAttribute()
    {
        return $this->payments()->sum('amount') ?? 0;
    }

    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->total_payments;
    }
}
