<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitQuizRequest;
use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use App\Services\QuizService;
use App\Sorts\PopularitySort;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class QuizController extends Controller
{
	public function __construct(protected QuizService $service)
	{
	}

	public function index(): AnonymousResourceCollection
	{
		$quizzes = QueryBuilder::for(Quiz::class)
		->with([
			'users' => function ($query) {
				$query->withPivot('completion_date', 'points', 'completion_time');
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
			->simplePaginate(9);

		return QuizResource::collection($quizzes);
	}

	public function show(Quiz $quiz): QuizResource
	{
		return new QuizResource($quiz->load([
			'users' => function ($query) {
				$query->withPivot('completion_date', 'points', 'completion_time');
			},
			'categories',
			'difficulty']));
	}

	public function submit(SubmitQuizRequest $request): JsonResponse
	{
		$validated = $request->validated();

		$quizId = $validated['quiz_id'];
		$time = $validated['completion_time'];
		$filledQuestions = $validated['filledQuestions'];

		return $this->service->submit($quizId, $time, $filledQuestions);
	}
}
