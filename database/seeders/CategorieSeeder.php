<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Develeppement web '
            ],
            [
                'name' => ' Développement Mobile '
            ],
            [
                'name' => 'Développement Desktop'
            ],
            [
                'name' => 'Full-Stack'
            ],
            [
                'name' => 'DevOps '
            ],
            [
                'name'=> 'UI/UX'
            ]
        ]);
    }
}
