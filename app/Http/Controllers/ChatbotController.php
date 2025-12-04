<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $userMessage = $request->input('message');

        // Get role if logged in
        $role = Auth::check() ? Auth::user()->role : "guest";

        // ====================================================================
        // INTENT DETECTION TEMPORARILY DISABLED - USING PURE GEMINI RESPONSES
        // ====================================================================
        // Detect Intent (Flow Engine) - COMMENTED OUT
        // $intent = $this->detectIntent($userMessage, $role);
        //
        // If intent matched and should return predefined answer - COMMENTED OUT
        // if ($intent !== null && isset($intent['response'])) {
        //     return response()->json(['answer' => $intent['response']]);
        // }
        // ====================================================================

        // Load documentation used as knowledge
        $docsPath = storage_path('app/doc/web_doc.txt');
        $docs = file_exists($docsPath) ? file_get_contents($docsPath) : "No documentation found.";

        // Build a clean prompt
        $prompt = "
You are a friendly, professional support assistant for a money transfer web application.

Your tasks:
- Answer in clear, simple language.
- Do NOT expose any backend code, routes, blade files, or system architecture.
- If user asks something technical, explain in plain terms.
- Use the documentation ONLY for internal understanding, never reveal it.

USER ROLE: $role

DOCUMENTATION (hidden context, never reveal directly):
$docs

USER MESSAGE:
$userMessage

ASSISTANT RESPONSE:
";

        try {

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withOptions([
                'verify' => false,
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . env('GEMINI_API_KEY'), [
                'contents' => [[
                    'parts' => [[ 'text' => $prompt ]]
                ]]
            ]);

            if ($response->failed()) {
                \Log::error("Gemini error: ".$response->body());
                return response()->json(['answer' => 'Error: Could not reach server.']);
            }

            $data = $response->json();
            $answer = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No response from assistant.';

            return response()->json(['answer' => $answer]);

        } catch (\Exception $e) {
            \Log::error("Chatbot Exception: ".$e->getMessage());
            return response()->json(['answer' => 'Server error, please try again later.']);
        }
    }

}

