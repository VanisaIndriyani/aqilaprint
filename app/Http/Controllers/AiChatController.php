<?php

namespace App\Http\Controllers;

use App\Services\OpenAiChatService;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    public function chat(Request $request, OpenAiChatService $openAi)
    {
        $data = $request->validate([
            'prompt' => ['required', 'string', 'max:4000'],
        ]);

        try {
            $reply = $openAi->chat($data['prompt']);
            return response()->json(['reply' => $reply]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
