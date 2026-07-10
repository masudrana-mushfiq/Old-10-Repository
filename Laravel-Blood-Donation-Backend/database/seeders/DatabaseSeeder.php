<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([
            // BangladeshLocationSeeder::class,
            AdminSeeder::class,
            // ReminderCategorySeeder::class,
            // ReminderSeeder::class,
        ]);
    }
}
