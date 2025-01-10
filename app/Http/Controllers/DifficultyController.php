<?php

namespace App\Http\Controllers;

use App\Models\Difficulty;
use Illuminate\Database\Eloquent\Collection;

class DifficultyController extends Controller
{
	public function index(): Collection
	{
		return Difficulty::all();
	}
}
