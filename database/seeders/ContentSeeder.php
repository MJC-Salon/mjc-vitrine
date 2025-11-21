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
            'content' => "<blockquote><p>Couveuse d'Envie et de Talents depuis 1962</p></blockquote>",
            'page_id' => 1,
        ]);

        Content::create([
            'title' => "Nos valeurs",
            'content' => "<ul><li>Éducation Populaire</li>
                            <li>Inclusion & Solidarité</li>
                            <li>Expérimentation Sociale</li>
                            <li>Démocratie au Quotidien</li>
                          </ul>",
            'page_id' => 1,
        ]);


        Content::create([
            'title' => "Test Content accueil",
            'content' => "bla bla bla blabl",
            'page_id' => 2,
        ]);
    }
}
