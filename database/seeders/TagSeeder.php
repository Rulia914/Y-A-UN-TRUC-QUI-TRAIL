<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    /**
     * Seed the tags attached to posts.
     */
    public function run(): void
    {
        $tagNames = [
            '#vegan-diet',
            '#summer',
            '#trek',
            '#mountain',
            '#winter',
            '#ultra-trail',
            '#bivouac',
            '#recette',
            '#ardennes',
            '#faune',
            '#zero-dechet',
            '#debutant',
        ];

        foreach ($tagNames as $tagName) {
            DB::table('tags')->insert([
                'name' => $tagName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
