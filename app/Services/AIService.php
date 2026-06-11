<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Generate AI summary and priority for a task.
     * Uses mock when AI_MOCK=true or API call fails.
     *
     * Prompt used:
     * "Analyze this task: Title: {title}. Description: {description}.
     *  Priority: {priority}. Due: {due_date}.
     *  Return JSON: { ai_summary: string, ai_priority: low|medium|high }"
     */
    public function generateSummary(Task $task): array
    {
        if (config('app.ai_mock', true) || env('AI_MOCK', true)) {
            return $this->mockResponse($task);
        }

        try {
            return $this->callOpenAI($task);
        } catch (\Exception $e) {
            Log::error('AI Service failed: ' . $e->getMessage());
            return $this->mockResponse($task);
        }
    }

    private function callOpenAI(Task $task): array
    {
        $prompt = $this->buildPrompt($task);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model'    => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a task management assistant. Return only valid JSON.'],
                ['role' => 'user',   'content' => $prompt],
            ],
            'max_tokens' => 200,
        ]);

        $content = $response->json('choices.0.message.content');
        $data    = json_decode($content, true);

        return [
            'ai_summary'  => $data['ai_summary']  ?? 'Unable to generate summary.',
            'ai_priority' => $data['ai_priority'] ?? $task->priority->value,
        ];
    }

    private function buildPrompt(Task $task): string
    {
        return sprintf(
            'Analyze this task and provide a concise summary and suggested priority.
                Task Title: %s
                Description: %s
                Current Priority: %s
                Due Date: %s

                Return ONLY valid JSON in this format:
                {"ai_summary": "2-3 sentence summary", "ai_priority": "low|medium|high"}',
            $task->title,
            $task->description ?? 'No description provided.',
            $task->priority->value,
            $task->due_date?->format('Y-m-d') ?? 'No due date'
        );
    }

    private function mockResponse(Task $task): array
    {
        $summaries = [
            'high'   => "This is a high-priority task requiring immediate attention. The task involves {$task->title} which should be addressed urgently. Recommend allocating dedicated resources.",
            'medium' => "This task has medium priority and should be scheduled within the current sprint. Focus area: {$task->title}. Ensure proper planning and resource allocation.",
            'low'    => "This is a low-priority task that can be handled when bandwidth allows. Task: {$task->title}. Can be deferred without significant impact.",
        ];

        $priority = $task->priority->value;

        return [
            'ai_summary'  => $summaries[$priority],
            'ai_priority' => $priority,
        ];
    }
}