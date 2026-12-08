<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherAccountController extends Controller
{
    public function index()
    {
        return view('admin.teachers.index', [
            'teachers' => User::query()->where('role', UserRole::Teacher->value)->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $teacher = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['username'].'@local.invalid',
            'password' => $data['password'],
            'role' => UserRole::Teacher,
            'is_active' => true,
            'must_change_password' => true,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'teacher.created',
            'subject_type' => User::class,
            'subject_id' => $teacher->id,
            'metadata' => ['username' => $teacher->username],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.teachers.index')->with('status', 'تم إنشاء حساب المعلم. شاركه اسم المستخدم وكلمة المرور المؤقتة بأمان.');
    }

    public function updateStatus(Request $request, User $teacher)
    {
        abort_unless($teacher->role === UserRole::Teacher, 404);
        $wasActive = $teacher->is_active;
        $teacher->is_active = ! $wasActive;
        $teacher->save();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => $teacher->is_active ? 'teacher.activated' : 'teacher.deactivated',
            'subject_type' => User::class,
            'subject_id' => $teacher->id,
            'metadata' => ['username' => $teacher->username],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', $teacher->is_active ? 'تم تفعيل حساب المعلم.' : 'تم تعطيل حساب المعلم.');
    }
}
