<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function send(Request $request) {
        $validated = $request->validate([ 
            'message' => ['required', 'string', 'max:2000'], 
        ]); 
        
        try { 
            $response = Http::timeout(120)
                ->acceptJson()
                ->post('http://127.0.0.1:11434/api/chat', [
                    'model' => 'deepseek-r1:1.5b',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful AI assistant. Keep answers clear and concise.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $validated['message'],
                        ],
                    ],
                    'stream' => false,
                ]); 
                    
            if ($response->failed()) { 
                return response()->json([ 
                    'message' => $response->json('error') ?? 'Ollama coulnot process the request.', 
                ], 
                $response->status());
            } 
                    
            return response()->json([ 
                'message' => $response->json('message.content'), 
            ]); 

        } catch (\Throwable $e) { 
            report($e); return response()->json([ 
                'message' => $e->getMessage(), 
            ], 500); 
        } 
    }
}
