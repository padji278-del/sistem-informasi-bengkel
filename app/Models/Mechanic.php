<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mechanic extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'specialization',
        'status',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
