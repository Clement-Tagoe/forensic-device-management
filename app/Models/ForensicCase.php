<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

#[Fillable(['case_id'])]
class ForensicCase extends Model
{
    use Userstamps, SoftDeletes;
    
    public function suspects(): HasMany
    {
        return $this->hasMany(Suspect::class);
    }

    public function exhibits(): HasManyThrough
    { 
        return $this->hasManyThrough(Exhibit::class, Suspect::class); 
    }
}
