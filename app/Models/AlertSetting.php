<?php

namespace App\Models;

use App\Models\Favorite;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AlertSetting extends Model {
    use HasFactory, SoftDeletes;

    protected $table = 'alert_settings';

    protected $fillable = [
        'user_id',
        'favorite_id',
        'wind_direction',
        'wind_speed_min',
        'wind_speed_max',
        'planning_ahead',
        'specific_day',
        'hours_of_day',
        'is_active',
        'status',
    ];

    protected $casts = [
        'user_id'        => 'integer',
        'favorite_id'    => 'integer',
        'wind_direction' => 'string',
        'wind_speed_min' => 'integer',
        'wind_speed_max' => 'integer',
        'planning_ahead' => 'boolean',
        'is_active'      => 'boolean',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function favorite(): BelongsTo {
        return $this->belongsTo(Favorite::class);
    }
}
