<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PumpStatus extends Model
{
    protected $table = 'pump_status';

    protected $fillable = ['status'];

    public $timestamps = false;
}
