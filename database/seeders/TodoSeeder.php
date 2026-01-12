<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('todos')->insert(
            [[
            'title' => 'this is second todo',
            'description' => 'this third todo description'
        ],[
            'title' => 'this is third todo',
            'description' => 'this third todo description'
        ],[
            'title' => 'this is fourth todo',  // $this->call([
        //     TodoSeeder::class,
        //     // OrderSeeder::class
        // ]);
            'description' => 'this fourth todo description'
        ]]);
    }
}
