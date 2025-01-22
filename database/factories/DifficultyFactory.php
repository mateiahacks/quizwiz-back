<?php

namespace Database\Factories;

use App\Enums\Difficulty as DifficultyEnum;
use App\Models\Difficulty;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Difficulty>
 */
class DifficultyFactory extends Factory
{
	protected $model = Difficulty::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'name'       => $this->faker->randomElement(DifficultyEnum::class),
			'bg_color'   => $this->faker->hexColor(),
			'text_color' => $this->faker->hexColor(),
		];
	}
}
