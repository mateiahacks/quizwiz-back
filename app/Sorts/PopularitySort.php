<?php

namespace App\Sorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class PopularitySort implements Sort
{
	public function __invoke(Builder $query, bool $descending, string $property)
	{
		$direction = $descending ? 'desc' : 'asc';
		$query->withCount('users')->orderBy('users_count', $direction);
	}
}
