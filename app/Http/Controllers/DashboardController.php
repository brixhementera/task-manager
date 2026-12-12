<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $projectsCount = $user->projects()->count();

        $assignedTasksCount = $user->assignedTasks()->count();
    
        $openTasksCount = $user->assignedTasks()
            ->where('status', '!=', 'done')
            ->count();

        return view('dashboard', compact(
            'projectsCount',
            'assignedTasksCount',
            'openTasksCount'
        ));
    }
}