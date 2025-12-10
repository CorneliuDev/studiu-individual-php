<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Mechanic;
use App\Models\Owner;

class Car extends Model {
    protected $table = "cars";
    protected $fillable = ["id", "name", "mechanic_id"];

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(Mechanic::class, 'mechanic_id', 'id');
    }

    public function owner(): HasOne
    {
        return $this->hasOne(Owner::class);
    }
}
