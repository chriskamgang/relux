<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Vetements', 'slug' => 'vetements', 'icon' => 'checkroom', 'sort_order' => 1],
            ['name' => 'Chaussures', 'slug' => 'chaussures', 'icon' => 'shoe', 'sort_order' => 2],
            ['name' => 'Electronique', 'slug' => 'electronique', 'icon' => 'phone_android', 'sort_order' => 3],
            ['name' => 'Maison', 'slug' => 'maison', 'icon' => 'home', 'sort_order' => 4],
            ['name' => 'Beaute', 'slug' => 'beaute', 'icon' => 'spa', 'sort_order' => 5],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'sports_soccer', 'sort_order' => 6],
            ['name' => 'Vehicules', 'slug' => 'vehicules', 'icon' => 'directions_car', 'sort_order' => 7],
            ['name' => 'Accessoires', 'slug' => 'accessoires', 'icon' => 'watch', 'sort_order' => 8],
            ['name' => 'Enfants', 'slug' => 'enfants', 'icon' => 'child_care', 'sort_order' => 9],
            ['name' => 'Autres', 'slug' => 'autres', 'icon' => 'grid_view', 'sort_order' => 10],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
