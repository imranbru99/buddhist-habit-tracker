<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SilaCheck extends Model
{
    protected $table = 'sila_checks';

    protected $fillable = ['training_name', 'checked_on', 'kept', 'precept', 'streak', 'broke', 'note'];

    protected $casts = ['checked_on' => 'date', 'kept' => 'boolean', 'broke' => 'boolean'];
}
