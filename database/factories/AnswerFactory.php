<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Answer;
use App\Models\Question;

class AnswerFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Answer::class;

	/**
	 * Define the model's default state.
	 */
	public function definition(): array
	{
		return [
			'question_id' => Question::factory(),
			'content'     => $this->faker->text(50),
			'is_correct'  => $this->faker->boolean(),
		];
	}
}
