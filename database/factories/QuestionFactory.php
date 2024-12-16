<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Question;
use App\Models\Quiz;

class QuestionFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Question::class;

	/**
	 * Define the model's default state.
	 */
	public function definition(): array
	{
		return [
			'quiz_id' => Quiz::factory(),
			'content' => $this->faker->text(50),
			'points'  => $this->faker->numberBetween(-10000, 10000),
		];
	}
}
