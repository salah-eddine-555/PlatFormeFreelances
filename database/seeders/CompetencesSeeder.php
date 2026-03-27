<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $competences = [
            'Développement web',
            'UI/UX Design',
            'Gestion de projet',
            'Marketing digital',
            'SEO',
            'Data Analysis',
            'Réseaux',
            'Cyber sécurité',
        ];

        foreach($competences as $comp){
            DB::table('competances')->insert([
                'name'=> $comp,
                'created_at'=> now(),
                'updated_at'=> now()
            ]);
        }
    }
}
