<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'              => $this->id,
			'title'           => $this->title,
			'image'           => $this->image,
			'difficulty_id'   => $this->difficulty_id,
			'total_time'      => $this->total_time,
			'instructions'    => $this->instructions,
			'description'     => $this->description,
			'created_at'      => $this->created_at->format('Y-m-d H:i:s'),
			'total_points'    => $this->questions()->sum('points'),
			'questions'       => QuestionResource::collection($this->questions),
			'categories'      => $this->whenLoaded('categories'),
			'difficulty'      => $this->whenLoaded('difficulty'),
			'users'           => $this->whenLoaded('users'),
		];
	}
}
