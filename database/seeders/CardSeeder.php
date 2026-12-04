<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Deck;
use Illuminate\Database\Seeder;

class CardSeeder extends Seeder
{
    public function run(): void
    {
        // cartes écrites à la main pour le paquet de démonstration
        $geo = Deck::where('title', 'Capitales du monde')->first();
        $cards = [
            ['Capitale de l\'Australie ?', 'Canberra'],
            ['Capitale du Canada ?', 'Ottawa'],
            ['Capitale du Brésil ?', 'Brasília'],
            ['Capitale de la Turquie ?', 'Ankara'],
            ['Capitale du Kazakhstan ?', 'Astana'],
            ['Capitale de la Mongolie ?', 'Oulan-Bator'],
            ['Capitale de la Nouvelle-Zélande ?', 'Wellington'],
            ['Capitale du Maroc ?', 'Rabat'],
        ];

        foreach ($cards as $card) {
            Card::create([
                'question' => $card[0],
                'answer' => $card[1],
                'deck_id' => $geo->id,
            ]);
        }

        // 8 cartes générées pour chacun des autres paquets
        foreach (Deck::where('id', '!=', $geo->id)->get() as $deck) {
            Card::factory(8)->create(['deck_id' => $deck->id]);
        }
    }
}
