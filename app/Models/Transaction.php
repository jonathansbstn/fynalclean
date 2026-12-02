<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['no', 'customer_id', 'customer_name', 'customer_phone', 'date', 'time', 'discount', 'tax', 'total', 'pay_method'];

    protected $casts = [
        'date' => 'date',
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('date')->orderByDesc('time')->orderByDesc('id');
    }
}
