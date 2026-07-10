<?php

namespace Database\Seeders;

use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;
use Illuminate\Database\Seeder;


class BangladeshLocationSeeder extends Seeder {
	public function run(): void {
		$locations = [
			'Dinajpur' => ['Ghoraghat'],
		];

		foreach ($locations as $zilaName => $upazilas) {
			$zila = Zila::create([
				'name' => $zilaName,
				'bn_name' => $zilaName,
			]);

			foreach ($upazilas as $upazilaName) {
				Upazila::create([
					'zila_id' => $zila->id,
					'name' => $upazilaName,
					'bn_name' => $upazilaName,
				]);
			}
		}
	}
}
