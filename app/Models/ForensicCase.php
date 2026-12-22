<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['case_id'])]
class ForensicCase extends Model
{
    public function suspects(): HasMany
    {
        return $this->hasMany(Suspect::class);
    }
}
