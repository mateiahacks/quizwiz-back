<?php

namespace Database\Factories;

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
			'description'      => $this->faker->sentence(15),
			'image'            => null,
			'difficulty_id'    => $this->faker->randomElement([1, 2, 3]),
			'total_time'       => $this->faker->numberBetween(60, 1000),
			'instructions'     => $this->faker->sentence(50),
		];
	}
}
