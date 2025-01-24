<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Difficulty;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class QuizFilterTest extends TestCase
{
	use RefreshDatabase;

	public function setUp(): void
	{
		parent::setUp();

		Difficulty::factory(3)
			->sequence(
				['name' => 'Low'],
				['name' => 'Middle'],
				['name' => 'High'],
			)
			->create();

		Quiz::factory()
			->hasCategories(2)
			->hasQuestions(5)
			->createMany([
				['difficulty_id' => 1, 'title' => 'Nice Quiz', 'created_at' => now()->subDays(4)],
				['difficulty_id' => 2, 'title' => 'Great questions', 'created_at' => now()->subDays(3)],
				['difficulty_id' => 3, 'title' => 'Funny one', 'created_at' => now()->subDays(1)],
				['difficulty_id' => 2, 'title' => 'Test quiz 1', 'created_at' => now()->subDays(2)],
			]);
	}

	public function test_filter_completed_by_me_should_return_correct_data(): void
	{
		$user = User::factory()->create();
		$quiz = Quiz::factory()->create();
		$user->quizzes()->attach($quiz);

		Auth::login($user);

		$response = $this->getJson('/api/quizzes?filter[completedByMe]=1');
		$response
			->assertStatus(200)
			->assertJsonCount(1, 'data')
			->assertJsonFragment(['title' => $quiz->title]);
	}

	public function test_filter_not_completed_by_me_should_return_correct_data(): void
	{
		$user = User::factory()->create();
		$quiz = Quiz::find(4);
		$user->quizzes()->attach($quiz);

		$response = $this->actingAs($user)->getJson('/api/quizzes?filter[notCompletedByMe]=1');
		$response
			->assertStatus(200)
			->assertJsonCount(3, 'data');
	}

	public function test_filter_by_difficulty_should_return_correct_data(): void
	{
		$response = $this->getJson('/api/quizzes?filter[difficulty_id]=1,2');

		$response->assertStatus(200)
			->assertJsonCount(3, 'data')
			->assertJsonFragment(['title' => 'Nice Quiz'])
			->assertJsonFragment(['title' => 'Great questions'])
			->assertJsonFragment(['title' => 'Test quiz 1']);
	}

	public function test_filter_quizzes_by_categories_should_return_correct_data(): void
	{
		$category1 = Category::factory()->create(['id' => 11, 'name' => 'Science']);
		$category2 = Category::factory()->create(['id' => 10, 'name' => 'Math']);

		$quiz1 = Quiz::factory()->create();
		$quiz2 = Quiz::factory()->create();

		$quiz1->categories()->attach($category1);
		$quiz2->categories()->attach($category2);

		$response = $this->getJson('/api/quizzes?filter[categories]=11,10');

		$response->assertStatus(200)
			->assertJsonCount(2, 'data')
			->assertJsonFragment(['title' => $quiz1->title])
			->assertJsonFragment(['title' => $quiz2->title]);
	}

	public function test_filter_quizzes_by_multiple_criteria_should_return_correct_data(): void
	{
		Quiz::find(2)->categories()->attach(Category::factory()->create(['id' => 10]));
		Quiz::find(4)->categories()->attach(Category::factory()->create(['id' => 11]));

		$response = $this->getJson('/api/quizzes?filter[difficulty_id]=2&filter[categories]=10,11');

		$response->assertStatus(200)
		->assertJsonCount(2, 'data')
		->assertJsonFragment(['title' => 'Great questions'])
		->assertJsonFragment(['title' => 'Test quiz 1']);
	}

	public function test_sort_quizzes_by_created_at_desc_should_return_in_correct_order(): void
	{
		$response = $this->getJson('/api/quizzes?sort=-created_at');

		$response->assertStatus(200)
			->assertJsonPath('data.0.title', 'Funny one')
			->assertJsonPath('data.1.title', 'Test quiz 1')
			->assertJsonPath('data.2.title', 'Great questions')
			->assertJsonPath('data.3.title', 'Nice Quiz');
	}

	public function test_sort_quizzes_by_created_at_asc_should_return_in_correct_order(): void
	{
		$response = $this->getJson('/api/quizzes?sort=created_at');

		$response->assertStatus(200)
			->assertJsonPath('data.0.title', 'Nice Quiz')
			->assertJsonPath('data.1.title', 'Great questions')
			->assertJsonPath('data.2.title', 'Test quiz 1')
			->assertJsonPath('data.3.title', 'Funny one');
	}

	public function test_sort_quizzes_by_title_asc_should_return_in_correct_order(): void
	{
		$response = $this->getJson('/api/quizzes?sort=title');

		$response->assertStatus(200)
			->assertJsonPath('data.0.title', 'Funny one')
			->assertJsonPath('data.1.title', 'Great questions')
			->assertJsonPath('data.2.title', 'Nice Quiz')
			->assertJsonPath('data.3.title', 'Test quiz 1');
	}

	public function test_sort_quizzes_by_title_desc_should_return_in_correct_order(): void
	{
		$response = $this->getJson('/api/quizzes?sort=-title');

		$response->assertStatus(200)
			->assertJsonPath('data.0.title', 'Test quiz 1')
			->assertJsonPath('data.1.title', 'Nice Quiz')
			->assertJsonPath('data.2.title', 'Great questions')
			->assertJsonPath('data.3.title', 'Funny one');
	}

	public function test_sort_by_popularity_asc_should_return_in_correct_order(): void
	{
		Quiz::find(3)->users()->attach(User::factory()->create());
		Quiz::find(3)->users()->attach(User::factory()->create());
		Quiz::find(4)->users()->attach(User::factory()->create());

		$response = $this->getJson('/api/quizzes?sort=popularity');

		$response->assertStatus(200)
			->assertJsonPath('data.3.title', 'Funny one')
			->assertJsonPath('data.2.title', 'Test quiz 1');
	}

	public function test_sort_by_popularity_desc_should_return_in_correct_order(): void
	{
		Quiz::find(3)->users()->attach(User::factory()->create());
		Quiz::find(3)->users()->attach(User::factory()->create());
		Quiz::find(4)->users()->attach(User::factory()->create());

		$response = $this->getJson('/api/quizzes?sort=-popularity');

		$response->assertStatus(200)
			->assertJsonPath('data.0.title', 'Funny one')
			->assertJsonPath('data.1.title', 'Test quiz 1');
	}

	public function test_filter_and_sort_combined_should_return_correct_data_in_correct_order(): void
	{
		Quiz::find(2)->categories()->attach(Category::factory()->create(['id' => 10]));
		Quiz::find(4)->categories()->attach(Category::factory()->create(['id' => 11]));

		$response = $this->getJson('/api/quizzes?filter[difficulty_id]=2&filter[categories]=10,11&sort=created_at');

		$response->assertStatus(200)
		->assertJsonCount(2, 'data')
		->assertJsonFragment(['title' => 'Test quiz 1'])
		->assertJsonFragment(['title' => 'Great questions']);
	}

	public function test_request_without_filters_should_be_successful_and_correct_length(): void
	{
		$response = $this->getJson('/api/quizzes');

		$response->assertStatus(200)->assertJsonCount(4, 'data');
	}
}
