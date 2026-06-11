<?php

namespace App\Http\Controllers;

use App\Services\TaskService;

class DashboardController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index()
    {
        $stats = $this->taskService->dashboardStats();
        return view('dashboard', compact('stats'));
    }
}