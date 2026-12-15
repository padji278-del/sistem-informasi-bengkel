<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'vehicle_id',
        'mechanic_id',
        'service_code',
        'complaint',
        'description',
        'service_cost',
        'status',
        'service_date',
    ];

    protected $casts = [
        'service_date' => 'date',
        'service_cost' => 'decimal:2',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}
