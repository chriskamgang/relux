<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        User::factory()->create([
            'name' => 'Chris K.',
            'email' => 'chris@relux.com',
            'city' => 'Douala',
            'country' => 'Cameroun',
        ]);
    }
}
