<?php

namespace Database\Seeders;

use App\Models\category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Categories_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories=[
            ['category_name'=>'history'],
             ['category_name'=>'Civilization'],
             ['category_name'=>'Arabic literature'],
             ['category_name'=>'engineering'],
             ['category_name'=>'philosophy'],
        ];
        foreach ($categories as $category) {
            category::create($category);
        }
    }
}
