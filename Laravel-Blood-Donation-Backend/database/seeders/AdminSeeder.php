<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class AdminSeeder extends Seeder {
	public function run(): void {
		// 1️⃣ Create roles
		$roles = [
			'super-admin',
			'admin',
			'organization-admin',
			'donor',
			'normal-user',
		];

		foreach ($roles as $roleName) {
			Role::firstOrCreate(['name' => $roleName]);
		}

		// 2️⃣ Create permissions
		$permissions = [
			'manage users',
			'manage donors',
			'view dashboard',
		];

		foreach ($permissions as $permissionName) {
			Permission::firstOrCreate(['name' => $permissionName]);
		}

		// Assign permissions to roles
		$superAdmin = Role::where('name', 'super-admin')->first();

		$superAdmin->givePermissionTo(Permission::all());
		// Get locations from database (created by BangladeshLocationSeeder)
		// Use the first available location from BangladeshLocationSeeder
		$zila = Zila::first();
		$upazila = $zila ? Upazila::where('zila_id', $zila->id)->first() : null;

		// If no locations exist (BangladeshLocationSeeder hasn't run), create default location
		if (!$zila) {
			$zila = Zila::create([
				'name' => 'Dinajpur',
				'bn_name' => 'দিনাজপুর',
			]);
		}

		if (!$upazila) {
			$upazila = Upazila::create([
				'zila_id' => $zila->id,
				'name' => 'Ghoraghat',
				'bn_name' => 'ঘোড়াঘাট',
			]);
		}

		// 3️⃣ Create default users
		$users = [
			[
				'name' => 'Super Admin',
				'email' => 'superadmin@gmail.com',
				'password' => Hash::make('jbsuperadmin7890'),
				'role' => 'super-admin',
				'phone_number' => '01712345678',
				'date_of_birth' => '1990-01-01',
				'gender' => 'male',
				'type' => 'admin',
				'zila_id' => $zila->id,
				'upazila_id' => $upazila->id,
			]

		];

		foreach ($users as $userData) {
			$user = User::firstOrCreate(
				['email' => $userData['email']],
				[
					'name' => $userData['name'],
					'password' => $userData['password'],
					'phone_number' => $userData['phone_number'],
					'date_of_birth' => $userData['date_of_birth'],
					'gender' => $userData['gender'],
					'type' => $userData['type'],
					'zila_id' => $userData['zila_id'],
					'upazila_id' => $userData['upazila_id'],
				]
			);
			$user->assignRole($userData['role']);
		}

		$this->command->info('✅ Roles, Permissions, and Users seeded successfully!');
	}
}
