<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Reminder\Models\Reminder;
use Modules\Reminder\Models\ReminderCategory;

class ReminderSeeder extends Seeder {
	public function run(): void {
		$users = User::take(10)->get();

		$categories = ReminderCategory::all();

			foreach ($categories->random(rand(1, 2)) as $category) {
				// Create reminder examples
				Reminder::factory()->create([
					'title' => 'Checkup for ' . $category->name,
					'description' => 'Regular reminder for ' . $category->name . ' category.',
					'reminder_category_id' => $category->id,
				]);
			}

	}
}
