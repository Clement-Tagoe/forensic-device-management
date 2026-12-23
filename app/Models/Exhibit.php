<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Unguarded]
class Exhibit extends Model
{
    public function Suspect(): BelongsTo
    {
        return $this->belongsTo(Suspect::class);
    }
}
