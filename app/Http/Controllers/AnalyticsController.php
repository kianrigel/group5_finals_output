<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function tasksPerUser()
    {
        $data = User::withCount('tasks')->get()->map(function ($user) {
            return [
                'user_id' => $user->id,
                'name' => $user->name,
                'task_count' => $user->tasks_count,
            ];
        });
        return response()->json($data);
    }

    public function taskStatus()
    {
        $data = Task::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
        return response()->json($data);
    }

    public function tasksPerProject()
    {
        $data = Project::withCount('tasks')->get()->map(function ($project) {
            return [
                'project_id' => $project->id,
                'name' => $project->name,
                'task_count' => $project->tasks_count,
            ];
        });
        return response()->json($data);
    }
}