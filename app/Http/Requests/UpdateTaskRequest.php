<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority'    => ['required', new Enum(TaskPriority::class)],
            'status'      => ['required', new Enum(TaskStatus::class)],
            'due_date'    => ['required', 'date'],
            'assigned_to' => ['required', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Task title is required.',
            'title.min'            => 'Title must be at least 3 characters.',
            'title.max'            => 'Title cannot exceed 255 characters.',
            'description.required' => 'Please provide a task description.',
            'description.min'      => 'Description must be at least 10 characters.',
            'description.max'      => 'Description cannot exceed 2000 characters.',
            'priority.required'    => 'Please select a priority level.',
            'status.required'      => 'Please select a status.',
            'due_date.required'    => 'Due date is required.',
            'due_date.date'        => 'Please enter a valid date.',
            'assigned_to.required' => 'Please assign this task to someone.',
            'assigned_to.exists'   => 'Selected user does not exist.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'       => 'Task Title',
            'description' => 'Description',
            'priority'    => 'Priority',
            'status'      => 'Status',
            'due_date'    => 'Due Date',
            'assigned_to' => 'Assigned To',
        ];
    }
}