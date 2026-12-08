<?php

namespace App\Enums;

enum AttemptStatus: string
{
    case InProgress = 'in_progress';
    case AwaitingTeacher = 'awaiting_teacher';
    case TeacherReopened = 'teacher_reopened';
    case Completed = 'completed';
    case Reset = 'reset';
}
