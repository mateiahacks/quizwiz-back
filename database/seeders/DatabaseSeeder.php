<?php

namespace Database\Seeders;

use App\Models\Config;
use App\Models\Difficulty;
use App\Models\Quiz;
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
				['name' => 'Low'],
				['name' => 'Middle'],
				['name' => 'High'],
			)
			->create();

		Config::create([
			'email'    => 'redberry@example.ge',
			'phone'    => '+995 557122112',
			'facebook' => 'https://fb.com',
			'linkedin' => 'https://linkedin.com',
		]);

		Quiz::factory()
			->hasCategories(2)
			->hasQuestions(5)
			->createMany([
				['difficulty_id' => 1, 'title' => 'Nice Quiz'],
				['difficulty_id' => 2, 'title' => 'Great questions'],
				['difficulty_id' => 3, 'title' => 'Funny one'],
				['difficulty_id' => 2, 'title' => 'Test quiz 1'],
			]);
	}
}
