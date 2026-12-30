<?php

namespace App\Models;

use App\Enums\ExhibitLocation;
use App\Enums\ExhibitStatus;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

#[Unguarded]
class Exhibit extends Model
{
    use Userstamps, SoftDeletes;
    
    protected $casts = [
        'status' => ExhibitStatus::class,
        'location' => ExhibitLocation::class,
    ];

    public function Suspect(): BelongsTo
    {
        return $this->belongsTo(Suspect::class);
    }

    public function WorkSessions(): HasMany
    {
        return $this->hasMany(WorkSession::class);
    }

    public function Assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
