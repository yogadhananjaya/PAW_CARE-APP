<?php

namespace App\Http\Controllers;

use App\Services\PawBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PawBotController extends Controller
{
    public function chat(Request $request, PawBotService $pawBot): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        return response()->json([
            'reply' => $pawBot->reply($validated['message']),
        ]);
    }
}
