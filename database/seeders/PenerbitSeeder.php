<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PenerbitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //input data ke table tbl_guru dengan data faker 
        $faker = Faker::create('id'); 
        
        // membuat data dummy sebanyak 10 record 
        for($x = 1; $x <= 10; $x++)
        { 
            // insert data dummy penerbit dengan faker 
            DB::table('tbl_penerbit')->insert([ 
                'nama_penerbit' => $faker->name, 
                'kota' => $faker->city, 
                'isbn' => $faker->numerify(11, true),
            ]); 
        }
    }
}
