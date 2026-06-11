<?php

namespace App\Services;

use App\Jobs\GenerateAISummaryJob;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $repo,
        private AIService $aiService
    ) {}

    public function getAll(array $filters = [])
    {
        if (!Auth::user()->isAdmin()) {
            $filters['user_id'] = Auth::id();
        }
        return $this->repo->all($filters);
    }

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['created_by'] = Auth::id();
            $task = $this->repo->create($data);
            GenerateAISummaryJob::dispatch($task);
            return $task;
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $task = $this->repo->update($id, $data);
            if (isset($data['title']) || isset($data['description'])) {
                GenerateAISummaryJob::dispatch($task);
            }
            return $task;
        });
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function restore(int $id): bool
    {
        return $this->repo->restore($id);
    }

    public function forceDelete(int $id): bool
    {
        return $this->repo->forceDelete($id);
    }

    public function getTrashed()
    {
        return $this->repo->trashed();
    }

    public function find(int $id)
    {
        return $this->repo->find($id);
    }

    public function generateAI(int $id)
    {
        $task   = $this->repo->find($id);
        $aiData = $this->aiService->generateSummary($task);
        return $this->repo->update($id, $aiData);
    }

    public function dashboardStats(): array
    {
        return $this->repo->dashboardStats();
    }

    public function updateStatus(int $id, string $status)
    {
        return $this->repo->update($id, ['status' => $status]);
    }
}