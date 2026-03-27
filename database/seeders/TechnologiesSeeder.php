<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechnologiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technologies = [
            'Laravel',
            'Vue.js',
            'React',
            'Angular',
            'Node.js',
            'Python',
            'Django',
            'Flutter',
        ];

        foreach($technologies as $tech){
            DB::table('technologies')->insert([
                'name'=> $tech,
                'created_at'=> now(),
                'updated_at'=> now()
            ]);
        }
    }
}
