<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExamAttempt;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('teacher.dashboard', ['attempts' => ExamAttempt::latest()->limit(50)->get()]);
    }
}
