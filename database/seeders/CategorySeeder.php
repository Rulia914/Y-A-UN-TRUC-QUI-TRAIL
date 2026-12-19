<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Seed the categories shared by posts and products.
     */
    public function run(): void
    {
        $categoryNames = [
            'Vegan Style',
            'Wild Life',
            'Trail Running',
            'Bivouac',
        ];

        foreach ($categoryNames as $categoryName) {
            DB::table('categories')->insert([
                'name' => $categoryName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
