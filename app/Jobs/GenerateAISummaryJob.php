<?php

namespace App\Jobs;

use App\Models\Task;
use App\Services\AIService;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateAISummaryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(private Task $task)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(AIService $aiService, TaskRepositoryInterface $repo): void
    {
        try {
            $aiData = $aiService->generateSummary($this->task);
            $repo->update($this->task->id, $aiData);
        } catch (\Exception $e) {
            Log::error("AI Job failed for task {$this->task->id}: " . $e->getMessage());
        }
    }
}
