<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class QuizService
{
	private function results(array $filledQuestions): array
	{
		$correctCount = 0;
		$wrongCount = 0;
		$totalPoints = 0;

		foreach ($filledQuestions as $filledQuestion) {
			$questionId = $filledQuestion['question_id'];
			$selectedAnswers = $filledQuestion['selected_answers'];
			$question = Question::find($questionId);

			$correctAnswers = Answer::where('question_id', $questionId)
				->where('is_correct', true)
				->pluck('id')
				->toArray();

			$selectedCorrectAnswers = count(array_intersect($selectedAnswers, $correctAnswers));
			$selectedWrongAnswers = count($selectedAnswers) - $selectedCorrectAnswers;

			$correctCount += $selectedCorrectAnswers;
			$wrongCount += $selectedWrongAnswers;

			if (count($correctAnswers) === $selectedCorrectAnswers) {
				$totalPoints += $question->points;
			}
		}

		return [
			'correct'      => $correctCount,
			'wrong'        => $wrongCount,
			'final_points' => $totalPoints,
		];
	}

	public function submit(int $quizId, int $time, array $filledQuestions): JsonResponse
	{
		$results = $this->results($filledQuestions);

		$user = User::find(Auth::id());
		if ($user && $user->email_verified_at) {
			$user->quizzes()->attach([
				$quizId => ['points' => $results['final_points'], 'completion_time' => $time],
			]);
		}

		return response()->json($results);
	}
}
