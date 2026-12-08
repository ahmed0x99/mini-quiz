<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamAttempt;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'total' => ExamAttempt::count(),
            'completed' => ExamAttempt::where('status', 'completed')->count(),
            'inProgress' => ExamAttempt::where('status', 'in_progress')->count(),
            'awaitingTeacher' => ExamAttempt::where('status', 'awaiting_teacher')->count(),
        ]);
    }
}
