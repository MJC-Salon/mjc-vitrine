<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Content::create([
            'title' => "Citation Bannière",
            'content' => "Couveuse d'Envie et de Talents depuis 1962",
            'page_id' => 1,
        ]);
    }
}
