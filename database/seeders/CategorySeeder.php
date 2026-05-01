<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Cars', 'slug' => 'cars', 'status' => 'active'],
            ['name' => 'Electronics', 'slug' => 'electronics', 'status' => 'active'],
            ['name' => 'Furniture', 'slug' => 'furniture', 'status' => 'active'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
