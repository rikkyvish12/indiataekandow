<?php

namespace App\Http\Controllers;

use App\Services\GeminiAgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAgentController extends Controller
{
    public function chat(Request $request, GeminiAgentService $agent): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
            'reset'   => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('reset')) {
            $request->session()->forget('ai_agent_interaction_id');
        }

        $previousId = $request->session()->get('ai_agent_interaction_id');
        $result = $agent->chat(trim($validated['message']), is_string($previousId) ? $previousId : null);

        if (!empty($result['interaction_id'])) {
            $request->session()->put('ai_agent_interaction_id', $result['interaction_id']);
        }

        return response()->json([
            'ok'         => $result['ok'],
            'configured' => $result['configured'],
            'reply'      => $result['reply'],
            'tools_used' => $result['tools_used'] ?? [],
        ], $result['ok'] || !$result['configured'] ? 200 : 502);
    }

    public function reset(Request $request): JsonResponse
    {
        $request->session()->forget('ai_agent_interaction_id');

        return response()->json(['ok' => true]);
    }
}
