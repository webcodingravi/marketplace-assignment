<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = Category::where('slug', 'cars')->first();
        $electronics = Category::where('slug', 'electronics')->first();

        $subCategories = [
            // Cars
            ['name' => 'SUV', 'slug' => 'suv', 'category_id' => $cars->id],
            ['name' => 'Sedan', 'slug' => 'sedan', 'category_id' => $cars->id],

            // Electronics
            ['name' => 'Mobile', 'slug' => 'mobile', 'category_id' => $electronics->id],
            ['name' => 'Laptop', 'slug' => 'laptop', 'category_id' => $electronics->id],
        ];

        foreach ($subCategories as $sub) {
            SubCategory::create([
                ...$sub,
                'status' => 'active',
            ]);
        }

    }
}
