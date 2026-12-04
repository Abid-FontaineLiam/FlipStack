<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deck extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Notes d'un utilisateur sur les cartes de ce paquet, indexées par card_id.
     */
    public function reviewsOf(int $userId): array
    {
        $reviews = [];

        foreach ($this->cards as $card) {
            $review = Review::where('user_id', $userId)->where('card_id', $card->id)->first();

            if ($review) {
                $reviews[$card->id] = $review;
            }
        }

        return $reviews;
    }
}
