# AI Task Management System
### Laravel 10 Machine Test — Adivinar Catalyst IT Solutions

---

## Project Overview

A full-stack **Task Management System** built with Laravel 10, featuring AI-powered task analysis, role-based access control, and a clean Repository Pattern architecture.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 10 |
| Frontend | Blade + Tailwind CSS |
| Database | MySQL |
| Auth | Laravel Breeze |
| Queue | Laravel Queue (database driver) |
| AI | Mocked AI (OpenAI ready) |
| Testing | PHPUnit Feature Tests |

---

## Architecture

### Request Lifecycle

Browser Request
↓
Middleware (auth, policy check)
↓
Controller (HTTP only — no business logic)
↓
FormRequest (validation + authorization)
↓
Service Layer (business logic + transactions)
↓
Repository Layer (database abstraction + caching)
↓
Eloquent Model
↓
Database (MySQL)

### Folder Structure
app/
├── Enums/
│   ├── TaskPriority.php          # low, medium, high
│   └── TaskStatus.php            # pending, in_progress, completed
├── Http/
│   ├── Controllers/
│   │   ├── TaskController.php    # Web controller
│   │   ├── DashboardController.php
│   │   └── Api/
│   │       └── TaskApiController.php  # REST API controller
│   ├── Requests/
│   │   ├── StoreTaskRequest.php  # Create validation
│   │   └── UpdateTaskRequest.php # Update validation
│   └── Resources/
│       └── TaskResource.php      # API response format
├── Jobs/
│   └── GenerateAISummaryJob.php  # Queued AI job
├── Models/
│   ├── User.php
│   └── Task.php                  # SoftDeletes enabled
├── Policies/
│   └── TaskPolicy.php            # Authorization rules
├── Providers/
│   └── RepositoryServiceProvider.php  # Binds interface to implementation
├── Repositories/
│   ├── Contracts/
│   │   └── TaskRepositoryInterface.php  # Interface
│   └── Eloquent/
│       └── TaskRepository.php    # Implementation + caching
└── Services/
├── AIService.php             # AI mock + OpenAI integration
└── TaskService.php           # Business logic

---

## Design Patterns Used

### 1. Repository Pattern
Abstracts database logic from business logic.

Controller → Service → Repository Interface → Eloquent Repository → DB

- `TaskRepositoryInterface` defines the contract
- `TaskRepository` implements it using Eloquent
- `RepositoryServiceProvider` binds interface to implementation
- Controller never touches Eloquent directly

### 2. Service Layer
All business logic lives in `TaskService`:
- Handles DB transactions
- Dispatches AI jobs
- Applies role-based filters
- No Eloquent queries — delegates to Repository

### 3. Policy Pattern
`TaskPolicy` controls who can do what:

view      → admin, assigned user, creator
create    → any authenticated user
update    → admin, creator
delete    → admin, creator
generateAI → admin, assigned user, creator

---

## AI Integration

### How It Works

Task Created / Updated
↓
TaskService::store() or update()
↓
GenerateAISummaryJob::dispatch($task)
↓
Job pushed to database queue
↓
Queue Worker picks up job (async)
↓
AIService::generateSummary($task)
↓
├── AI_MOCK=true  → mockResponse()
└── AI_MOCK=false → callOpenAI()
↓
OpenAI GPT-3.5 API
↓
Task updated with:

ai_summary  (2-3 sentence analysis)
ai_priority (suggested priority level)
↓
Visible on Task Detail page

### AI Prompt Used

Analyze this task and provide a concise summary and suggested priority.
Task Title: {title}
Description: {description}
Current Priority: {priority}
Due Date: {due_date}
Return ONLY valid JSON:
{"ai_summary": "2-3 sentence summary", "ai_priority": "low|medium|high"}

### Mock AI Response (AI_MOCK=true)
When `AI_MOCK=true` in `.env`, the system returns intelligent responses based on task priority — no API key needed:

| Priority | Mock Response |
|----------|--------------|
| High | "High-priority task requiring immediate attention..." |
| Medium | "Medium priority — schedule within current sprint..." |
| Low | "Low priority — can be deferred when bandwidth allows..." |

### Switch to Real OpenAI
```env
AI_MOCK=false
OPENAI_API_KEY=sk-your-key-here
```
No code changes needed — just update `.env`!

---

## Database Schema

### users
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar | User name |
| email | varchar | Unique email |
| password | varchar | Hashed password |
| role | enum | admin / user |

### tasks
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| title | varchar | Task title |
| description | text | Task description |
| priority | enum | low/medium/high |
| status | enum | pending/in_progress/completed |
| due_date | date | Task due date |
| assigned_to | FK | User assigned to task |
| created_by | FK | User who created task |
| ai_summary | text | AI generated summary |
| ai_priority | enum | AI suggested priority |
| deleted_at | timestamp | Soft delete timestamp |

---

## Installation & Setup

### Requirements
- PHP 8.2+
- Composer
- MySQL
- Node.js & NPM

### Steps

```bash
# 1. Clone repository
git clone https://github.com/YOUR_USERNAME/task-manager.git
cd task-manager

# 2. Install dependencies
composer install
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password

# 5. Run migrations and seed
php artisan migrate
php artisan db:seed

# 6. Build frontend
npm run build

# 7. Start queue worker (new terminal)
php artisan queue:work

# 8. Start server
php artisan serve
```

Visit: **http://127.0.0.1:8000**

---

##  Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@test.com | password |
| User | user@test.com | password |

---

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/tasks | List all tasks |
| POST | /api/tasks | Create new task |
| PATCH | /api/tasks/{id}/status | Update task status |
| GET | /api/tasks/{id}/ai-summary | Generate AI summary |

All API routes protected by **Laravel Sanctum**.

---

## Features

- [x] Repository Pattern (mandatory)
- [x] Service Layer
- [x] Policy-based Authorization
- [x] AI Integration (Mock + OpenAI ready)
- [x] Queued AI Job (bonus)
- [x] Repository Caching (bonus)
- [x] Feature Tests (bonus)
- [x] Soft Delete with Trash page
- [x] Full Form Validation
- [x] REST API with Resources
- [x] Role-based Access Control
- [x] Dashboard with Charts
- [x] Clean Blade UI

---

##  Running Tests

```bash
php artisan test
```

Expected:
PASS Tests\Feature\TaskTest
. admin can view all tasks
. user can only see assigned tasks
. user can create task
. task creation requires title
. unauthorized user cannot delete task
. api returns tasks json

---

## Developer

Built for Adivinar Catalyst IT Solutions — Laravel Senior Machine Test

## Credentials
Admin 
username : admin@test.com
pass : password

user
username : user@test.com
pass : password
