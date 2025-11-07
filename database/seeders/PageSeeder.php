<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::create(["title" => "accueil", "route" => "home"]);
        Page::create(["title" => "historique", "route" => "history"]);
        Page::create(["title" => "administration", "route" => "administration"]);
        Page::create(["title" => "contact", "route" => "contact"]);
        Page::create(["title" => "rgpd", "route" => "rgpd"]);
    }
}
