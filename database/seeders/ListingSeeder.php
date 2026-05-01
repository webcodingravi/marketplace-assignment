<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        $cars = Category::where('slug', 'cars')->first();
        $suv = SubCategory::where('slug', 'suv')->first();

        for ($i = 1; $i <= 10; $i++) {
            Listing::create([
                'name' => 'Demo Product '.$i,
                'slug' => 'demo-product-'.$i,
                'type' => 'product',
                'description' => 'Demo description',
                'category_id' => $cars->id,
                'sub_category_id' => $suv->id,
                'price' => rand(1000, 50000),
                'country' => 'India',
                'state' => 'Delhi',
                'city' => 'Delhi',
                'area' => 'Area '.$i,
                'status' => 'active',
                'user_id' => $user->id,
            ]);
        }
    }
}
