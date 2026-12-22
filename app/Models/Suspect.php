<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Suspect extends Model
{
    public function ForensicCase(): BelongsTo
    {
        return $this->belongsTo(ForensicCase::class);
    }
}
