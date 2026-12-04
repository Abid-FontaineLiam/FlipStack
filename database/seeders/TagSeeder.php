<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Langues', 'Histoire', 'Informatique', 'Mathématiques', 'Sciences', 'Géographie', 'Musique'];

        foreach ($names as $name) {
            Tag::create(['name' => $name]);
        }
    }
}
