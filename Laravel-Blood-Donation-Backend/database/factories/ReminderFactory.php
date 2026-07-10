<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Reminder\Models\Reminder;

class ReminderFactory extends Factory {
	protected $model = Reminder::class;

	public function definition(): array {
		return [
			'title' => $this->faker->sentence(3),
			'description' => $this->faker->paragraph(),
			'remind_at' => now()->addDays(rand(1, 10)),
			'reminder_category_id' => null,
		];
	}
}
