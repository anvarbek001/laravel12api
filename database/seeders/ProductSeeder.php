<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // 40 ta product yaratish
        foreach (range(1, 40) as $index) {
            // Boshqa seederdan categoryni olish
            $category = Category::inRandomOrder()->first();  // Tasodifiy kategoriya

            Product::create([
                'category_id' => $category->id,  // Kategoriyani tasodifiy tanlash
                'name' => $faker->word(),
                'photo' => $faker->imageUrl(640, 480, 'products', true),
                'price' => $faker->numberBetween(1000, 100000),
                'content' => $faker->paragraph(),
                'description' => $faker->text(),
                'rating' => $faker->randomFloat(1, 1, 5),  // 1-5 orasida tasodifiy reyting
            ]);
        }
    }
}
