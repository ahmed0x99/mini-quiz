<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ExamSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['settings' => ExamSetting::first()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:480'],
        ]);
        $settings = ExamSetting::firstOrCreate([], ['duration_minutes' => 5, 'is_enabled' => true]);
        $before = $settings->only(['duration_minutes', 'is_enabled']);
        $settings->fill($data + ['is_enabled' => $request->boolean('is_enabled')])->save();
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'settings.updated',
            'subject_type' => ExamSetting::class,
            'subject_id' => $settings->id,
            'metadata' => ['before' => $before, 'after' => $settings->only(['duration_minutes', 'is_enabled'])],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'تم حفظ إعدادات الاختبار.');
    }
}
