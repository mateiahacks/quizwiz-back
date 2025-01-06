<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Config;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;

class ConfigController extends Controller
{
	public function show(): JsonResponse
	{
		$config = Config::first();
		if (!$config) {
			return response()->json(['message' => 'Not found'], 404);
		}
		$response = [
			'email'          => $config->email,
			'phone'          => $config->phone,
			'facebook'       => $config->facebook,
			'linkedin'       => $config->linkedin,
			'quiz_count'     => Quiz::count(),
			'category_count' => Category::count(),
		];
		return response()->json($response);
	}
}
