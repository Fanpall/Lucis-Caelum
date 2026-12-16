<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quest extends Model
{
    protected $fillable = ['title', 'description', 'reward', 'max_players', 'status'];

    public function progress(): HasMany
    {
        return $this->hasMany(QuestProgress::class);
    }
}
