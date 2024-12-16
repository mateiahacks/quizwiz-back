<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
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
            'title' => $this->faker->sentence(4),
            'image' => $this->faker->word(),
            'difficulty_level' => $this->faker->word(),
            'total_time' => $this->faker->numberBetween(-10000, 10000),
            'total_users' => $this->faker->numberBetween(-10000, 10000),
            'instructions' => $this->faker->word(),
        ];
    }
}
