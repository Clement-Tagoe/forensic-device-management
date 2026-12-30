<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkSession extends Model
{
    public function Exhibit(): BelongsTo
    {
        return $this->belongsTo(Exhibit::class);
    }
}
