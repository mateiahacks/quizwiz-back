<?php

namespace App\Http\Controllers;

use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use App\Sorts\PopularitySort;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class QuizController extends Controller
{
	public function index(): AnonymousResourceCollection
	{
		$quizzes = QueryBuilder::for(Quiz::class)
		->with([
			'users' => function ($query) {
				$query->withPivot('completion_date', 'points');
			},
			'categories',
			'difficulty'])
			->allowedFilters([
				AllowedFilter::scope('categories', 'filterByCategory'),
				AllowedFilter::exact('difficulty_id'),
				AllowedFilter::scope('completedByMe'),
				AllowedFilter::scope('notCompletedByMe'),
				'title',
			])
			->allowedSorts([
				'title',
				'created_at',
				AllowedSort::custom('popularity', new PopularitySort()),
			])
			->simplePaginate(5);

		return QuizResource::collection($quizzes);
	}

	public function show(Quiz $quiz): QuizResource
	{
		return new QuizResource($quiz->load([
			'users' => function ($query) {
				$query->withPivot('completion_date', 'points');
			},
			'categories',
			'questions' => function ($query) {
				$query->with('answers');
			},
			'difficulty']));
	}
}
