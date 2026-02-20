<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void {
    \App\Models\Category::insert([
        ['nom' => 'Annonces Officielles', 'icone' => '', 'ordre' => 1],
        ['nom' => 'Discussions Générales', 'icone' => '', 'ordre' => 2],
        ['nom' => 'Organisation Événements', 'icone' => '', 'ordre' => 3],
        ['nom' => 'Souvenirs du CEG', 'icone' => '🎓', 'ordre' => 4],
    ]);
}
}
