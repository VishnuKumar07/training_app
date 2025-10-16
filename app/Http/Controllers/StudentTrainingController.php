<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;
use App\Models\TrainingSchedule;
use App\Models\StudentTraining;
use Illuminate\Support\Facades\Auth;

class StudentTrainingController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $schedules = TrainingSchedule::with(['student', 'course'])->get();
        $studentTraining = StudentTraining::get()->keyBy('training_schedule_id');
        return view('admin.student_opt', compact('schedules', 'studentTraining'));
    }
}
