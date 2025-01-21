<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'                   => $this->id,
			'content'              => $this->content,
			'answers'              => AnswerResource::collection($this->answers),
			'points'               => $this->points,
			'correct_answer_count' => $this->answers->where('is_correct', true)->count(),
		];
	}
}
