<?php

use App\Ai\Agents\StudyCompanion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Ai\Agents\StudyAnalyzer;
use Illuminate\Support\Facades\Validator;

Route::get('/chat', fn () => view('chat'));

// Tahap 06 (Conversation Memory) + Tahap 08 (Error Handling)
Route::post('/chat', function (Request $request) {
    $request->validate([
        'prompt' => ['required', 'string', 'max:2000'],
        'conversation_id' => ['nullable', 'string'],
    ]);

    try {
        $user = $request->user() ?? User::firstOrCreate(
            ['email' => 'demo@doscom.org'],
            ['name' => 'Mahasiswa', 'password' => bcrypt('secret')]
        );

        $agent = new StudyCompanion;
        $conversationId = $request->input('conversation_id');
        $prompt = $request->input('prompt');

        $response = $conversationId
            ? $agent->continue($conversationId, as: $user)->prompt($prompt, model: 'gemini-2.5-flash')
            : $agent->forUser($user)->prompt($prompt, model: 'gemini-2.5-flash');

        return response()->json([
            'response' => (string) $response,
            'conversation_id' => $response->conversationId,
        ]);
    } catch (\Throwable $e) {
        report($e); // Catat detail error ke log Laravel (storage/logs/laravel.log)

        return response()->json([
            'message' => 'Maaf, AI sedang tidak dapat digunakan.',
        ], 503);
    }
});

// Tahap 07: Streaming Response (SSE)
Route::get('/chat/stream', function () {
    return (new StudyCompanion)
        ->stream('Jelaskan apa itu Laravel.', model: 'gemini-2.5-flash');
});

// Pertemuan 3: Structured Output + Laravel Validator
Route::get('/analyze', fn () => view('analyze'));

Route::post('/analyze', function (Request $request) {
    $request->validate([
        'material' => ['required', 'string', 'max:5000'],
    ]);

    try {
        $prompt = <<<PROMPT
        ROLE: Kamu adalah tutor pemrograman untuk mahasiswa.
        CONTEXT: Mahasiswa sedang mempelajari materi berikut:
        {$request->input('material')}
        INSTRUCTION: Analisis topik utama, tentukan tingkat kesulitan (Mudah, Menengah, atau Sulit), buat ringkasan singkat, dan daftar poin-poin pentingnya.
        OUTPUT FORMAT: Kembalikan data terstruktur sesuai skema JSON.
        PROMPT;

        $response = (new StudyAnalyzer)->prompt($prompt, model: 'gemini-2.5-flash');

        $data = [
            'topic' => $response['topic'],
            'difficulty' => $response['difficulty'],
            'summary' => $response['summary'],
            'key_points' => $response['key_points'],
        ];

        $validated = Validator::make($data, [
            'topic' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', 'in:Mudah,Menengah,Sulit'],
            'summary' => ['required', 'string'],
            'key_points' => ['required', 'array'],
            'key_points.*' => ['required', 'string'],
        ])->validate();

        return response()->json($validated);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'message' => 'Maaf, AI sedang tidak dapat digunakan.',
        ], 503);
    }
});