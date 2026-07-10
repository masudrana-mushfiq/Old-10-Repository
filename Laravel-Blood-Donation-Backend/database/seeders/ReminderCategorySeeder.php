<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Reminder\Models\ReminderCategory;

class ReminderCategorySeeder extends Seeder {
	public function run(): void {
		$categories = [
			['name' => 'Normal', 'description' => 'General health reminders'],
			['name' => 'Diabetic', 'description' => 'Reminders for diabetic patients'],
			['name' => 'Heart', 'description' => 'Reminders for heart patients'],
			['name' => 'Child', 'description' => 'Reminders related to child care'],
		];

		foreach ($categories as $category) {
			ReminderCategory::firstOrCreate(['name' => $category['name']], $category);
		}
	}
}
