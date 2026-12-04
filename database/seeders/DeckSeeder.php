<?php

namespace Database\Seeders;

use App\Models\Deck;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeckSeeder extends Seeder
{
    public function run(): void
    {
        $tagIds = [];
        foreach (Tag::all() as $tag) {
            $tagIds[] = $tag->id;
        }

        // paquet réaliste pour le compte de démonstration
        $testUser = User::where('email', 'test@example.com')->first();
        $geo = Deck::create([
            'title' => 'Capitales du monde',
            'description' => 'Réviser les capitales des principaux pays.',
            'user_id' => $testUser->id,
        ]);
        $geo->tags()->attach(Tag::where('name', 'Géographie')->first()->id);

        // 2 paquets aléatoires par utilisateur, chacun lié à 1 ou 2 thèmes
        foreach (User::all() as $user) {
            $decks = Deck::factory(2)->create(['user_id' => $user->id]);

            foreach ($decks as $deck) {
                $deck->tags()->attach(fake()->randomElements($tagIds, fake()->numberBetween(1, 2)));
            }
        }
    }
}
