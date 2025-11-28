<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        
        $categories = ['Fiction', 'Non-Fiction', 'Science', 'History', 'Biography', 'Technology', 'Fantasy', 'Mystery'];

        for ($i = 0; $i < 10; $i++) {
            Book::create([
                'title' => $faker->sentence(3),
                'author' => $faker->name(),
                'isbn' => $faker->isbn13(),
                'category' => $faker->randomElement($categories),
                'quantity' => $faker->numberBetween(1, 50),
                'price' => $faker->randomFloat(2, 100, 2000),
                'publication_year' => $faker->year()
            ]);
        }
    }
}