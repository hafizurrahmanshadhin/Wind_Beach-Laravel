<?php

namespace App\Models;

use App\Models\AlertSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Favorite extends Model {
    use HasFactory, SoftDeletes;

    protected $table    = 'favorites';
    protected $fillable = [
        'user_id',
        'name',
        'latitude',
        'longitude',
        'is_favorite',
    ];

    protected $casts = [
        'user_id'     => 'integer',
        'name'        => 'string',
        'latitude'    => 'double',
        'longitude'   => 'double',
        'is_favorite' => 'boolean',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function alertSettings(): HasMany {
        return $this->hasMany(AlertSetting::class);
    }
}
