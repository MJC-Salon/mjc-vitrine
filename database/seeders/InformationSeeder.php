<?php

namespace Database\Seeders;

use App\Models\Information;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Information::create([
            'label' => "MJC Centre-ville",
            'address' => "17 Boulevard Aristide Briand", 
            'cp' => "13300", 
            'city' => "Salon-de-Provence",
            'tel' => "04.90.56.96.80", 
            'email' => "accueil@mjcsalon.fr",
            'hours' => "Du lundi au vendredi, de 8h30 à 12h00 et de 13h30 à 19h00",
        ]);

        Information::create([
            'label' => "MJC Canourgues",
            'address' => "Centre commercial Cap Canourgues", 
            'cp' => "13300", 
            'city' => "Salon-de-Provence",
            'tel' => "04.90.45.04.57", 
            'email' => "noramjccanourgues@mjcsalon.fr",
            'hours' => "Du lundi au vendredi, de 9h00 à 12h00 et de 13h30 à 18h00",
        ]);
    }
}
