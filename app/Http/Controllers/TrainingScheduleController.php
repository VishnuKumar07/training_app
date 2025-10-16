<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;
use App\Models\Course;
use App\Models\Trainer;
use App\Models\StudentTraining;
use App\Models\TrainingSchedule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TrainingScheduleController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $students = Students::all();
        $allcourses = Course::all();
        $alltrainers = Trainer::all();
        return view('admin.training_schedule', compact('students', 'allcourses','alltrainers'));
    }

    public function getData(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $schedules = TrainingSchedule::with(['student', 'course', 'trainer'])->get();

        $data = $schedules->map(function($schedule){
            return [
                'id' => $schedule->id,
                'student_name' => $schedule->student->name ?? '',
                'course_name'  => $schedule->course->course ?? '',
                'trainer_name' => $schedule->trainer->name ?? '',
                'start_date'   => $schedule->start_date,
                'end_date'     => $schedule->end_date,
                'venue'        => $schedule->venue,
                'status'       => $schedule->status,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function createtrainingSchedule(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $validator = Validator::make($request->all(), [
            'student'    => 'required|exists:students,id',
            'course'     => 'required|exists:courses,id',
            'trainer'    => 'required|exists:trainers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'venue'      => 'required|string|max:255',
            'status'     => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $schedule = TrainingSchedule::create([
            'student_id' => $request->student,
            'course_id'  => $request->course,
            'trainer_id' => $request->trainer,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'venue'      => $request->venue,
            'status'     => $request->status,
        ]);

         StudentTraining::create([
            'student_id' => $request->student,
            'training_schedule_id' => $schedule->id,
            'status' => 'opted_out',
        ]);

        return response()->json(['status' => true, 'message' => 'Training schedule added successfully!', 'schedule' => $schedule]);
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $schedule = TrainingSchedule::find($id);
        if (!$schedule) {
            return response()->json(['status' => false, 'message' => 'Training schedule not found!'], 404);
        }
        return response()->json(['status' => true, 'schedule' => $schedule]);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $schedule = TrainingSchedule::find($id);
        if (!$schedule) {
            return response()->json(['status' => false, 'message' => 'Training schedule not found!'], 404);
        }

        $validator = Validator::make($request->all(), [
            'student'    => 'required|exists:students,id',
            'course'     => 'required|exists:courses,id',
            'trainer'    => 'required|exists:trainers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'venue'      => 'required|string|max:255',
            'status'     => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $schedule->update([
            'student_id' => $request->student,
            'course_id'  => $request->course,
            'trainer_id' => $request->trainer,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'venue'      => $request->venue,
            'status'     => $request->status,
        ]);

        StudentTraining::updateOrCreate(
            ['training_schedule_id' => $schedule->id],
            [
                'student_id' => $request->student,
            ]
        );

        return response()->json(['status' => true, 'message' => 'Training schedule updated successfully!', 'schedule' => $schedule]);
    }

    public function delete($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $schedule = TrainingSchedule::find($id);

        if (!$schedule) {
            return response()->json([
                'status' => false,
                'message' => 'Training schedule not found.'
            ], 404);
        }

        $schedule->delete();

        return response()->json([
            'status' => true,
            'message' => 'Training schedule deleted successfully.'
        ]);
    }


}
