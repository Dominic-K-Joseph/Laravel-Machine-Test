<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class TaskRepository implements TaskRepositoryInterface
{
    public function all(array $filters = []): LengthAwarePaginator
    {
        return Task::query()
            ->with(['assignee', 'creator'])
            ->when(
                isset($filters['user_id']),
                fn($q) => $q->where(function ($query) use ($filters) {
                    $query->where('assigned_to', $filters['user_id'])
                          ->orWhere('created_by', $filters['user_id']);
                })
            )
            ->when($filters['status'] ?? null,   fn($q, $v) => $q->where('status', $v))
            ->when($filters['priority'] ?? null,  fn($q, $v) => $q->where('priority', $v))
            ->when($filters['search'] ?? null,    fn($q, $v) => $q->where('title', 'like', "%$v%"))
            ->latest()
            ->paginate(10);
            // ->withQueryString();
    }

    public function find(int $id): Task
    {
        return Task::with(['assignee', 'creator'])->findOrFail($id);
    }

    public function create(array $data): Task
    {
        $task = Task::create($data);
        $this->clearCache();
        return $task;
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->find($id);
        $task->update($data);
        $this->clearCache();
        return $task->fresh();
    }

    public function delete(int $id): bool
    {
        $task = $this->find($id);
        $this->clearCache();
        return $task->delete(); 
    }

    public function restore(int $id): bool
    {
        $task = Task::withTrashed()->findOrFail($id);
        $this->clearCache();
        return $task->restore();
    }

    public function forceDelete(int $id): bool
    {
        $task = Task::withTrashed()->findOrFail($id);
        $this->clearCache();
        return $task->forceDelete();
    }

    public function trashed(array $filters = []): LengthAwarePaginator
    {
        return Task::onlyTrashed()
            ->with(['assignee', 'creator'])
            ->latest()
            ->paginate(10);
            // ->withQueryString();
    }

    public function dashboardStats(): array
    {
        return Cache::remember('dashboard_stats', 300, function () {
            return [
                'total'       => Task::count(),
                'completed'   => Task::where('status', 'completed')->count(),
                'pending'     => Task::where('status', 'pending')->count(),
                'high'        => Task::where('priority', 'high')->count(),
                'in_progress' => Task::where('status', 'in_progress')->count(),
                'trashed'     => Task::onlyTrashed()->count(), // 👈 trash count
            ];
        });
    }

    private function clearCache(): void
    {
        Cache::forget('dashboard_stats');
    }
}