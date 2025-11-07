<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(["title" => "Danses", "color" => "#E38B4E", "img" => "img/activities/Danses.png", "slug" => "danse"]);
        Category::create(["title" => "La Forme au Quotidien", "color" => "#7CB597", "img" => "img/activities/La Forme au quotidien.png", "slug" => "forme"]);
        Category::create(["title" => "Théâtre Musique et Expression", "color" => "#F8E08E", "text_color" => "#00006E", "img" => "img/activities/théatre musique et expression.png", "slug" => "theatre"]);
        Category::create(["title" => "Arts Plastiques", "color" => "#E89BBF", "img" => "img/activities/arts plastiques.png", "slug" => "arts"]);
        Category::create(["title" => "Langues & Découvertes", "color" => "#8B6FAF", "img" => "img/activities/langues et découvertes.png", "slug" => "langues"]);
        Category::create(["title" => "Sports", "color" => "#4A7DB5", "img" => "img/activities/sports.png", "slug" => "sports"]);
        Category::create(["title" => "Arts Martiaux", "color" => "#F4C542", "img" => "img/activities/arts martiaux.png", "slug" => "martiaux"]);
    }
}
