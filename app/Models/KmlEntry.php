<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KmlEntry extends Model {
    protected $fillable = [
        'name',
        'coordinates',
    ];
}
