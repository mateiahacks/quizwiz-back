<?php

namespace Database\Seeders;

use App\Enums\Difficulty as DifficultyEnum;
use App\Models\Answer;
use App\Models\Difficulty;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
	/**
	 * Seed the application's database.
	 */
	public function run(): void
	{
		// Create admin user
		User::factory()->create([
			'name'     => 'admin',
			'email'    => 'admin@gmail.com',
			'password' => bcrypt('admin123'),
			'is_admin' => true,
		]);

		Difficulty::factory(3)
			->sequence(
				['name' => DifficultyEnum::LOW],
				['name' => DifficultyEnum::MIDDLE],
				['name' => DifficultyEnum::HIGH],
			)
			->create();

		Answer::factory(10)->create();
	}
}
