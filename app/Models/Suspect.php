<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

#[Unguarded]
class Suspect extends Model
{
    use Userstamps, SoftDeletes;
    
    public function ForensicCase(): BelongsTo
    {
        return $this->belongsTo(ForensicCase::class);
    }

    public function Exhibits(): HasMany
    {
        return $this->hasMany(Exhibit::class);
    }
}
