<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = ['name'];

    public function decks(): BelongsToMany
    {
        return $this->belongsToMany(Deck::class);
    }
}
