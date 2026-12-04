<?php

namespace App\Models;

use Database\Factories\AchievementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Achievement extends Model
{
    /** @use HasFactory<AchievementFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['code', 'titre', 'description'];

    /**
     * Les utilisateurs qui ont débloqué cet achievement
     * (la date de déblocage est dans pivot->created_at).
     */
    public function myusers(): BelongsToMany
    {
        return $this->belongsToMany(Myuser::class)->withTimestamps();
    }
}
