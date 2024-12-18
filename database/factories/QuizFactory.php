<?php

namespace Database\Factories;

use App\Models\Difficulty;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Quiz;

class QuizFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Quiz::class;

	/**
	 * Define the model's default state.
	 */
	public function definition(): array
	{
		return [
			'title'            => $this->faker->sentence(4),
			'image'            => $this->faker->word(),
			'difficulty_id'    => Difficulty::factory(),
			'total_time'       => $this->faker->numberBetween(60, 1000),
			'instructions'     => $this->faker->sentence(50),
		];
	}
}
