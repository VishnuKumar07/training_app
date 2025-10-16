<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class StudentsController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $getcourses = Course::select('id', 'course')->get();
        return view('admin.students', compact('getcourses'));
    }


    public function getData(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $students = Students::with('course')
            ->select('id', 'name', 'email', 'phone', 'course_id')
            ->get();

        $data = $students->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'course' => $student->course->course ?? 'N/A',
            ];
        });
        return response()->json(['data' => $data]);
    }

    public function createStudent(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|unique:students,phone',
            'password' => 'required|min:6',
        ]);

       $createStudent = Students::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'course_id' => $request->course,
        ]);

        if($createStudent)
        {
            return response()->json([
                'status' => true,
                'message' => 'Student added successfully!'
            ], 200);
        }
        else
        {
            response()->json([
                'status' => false,
                'message' => 'Unable to add Student!'
            ], 400);
        }


    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $student = Students::find($id);
        if (!$student) return response()->json(['status' => false, 'message' => 'Student not found']);
        return response()->json(['status' => true, 'data' => $student]);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $student = Students::find($id);
        if (!$student) {
            return response()->json(['status' => false, 'message' => 'Student not found']);
        }

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email,' . $id,
            'phone'  => 'required|digits:10',
            'course' => 'required',
            'password' => 'nullable|min:6'
        ]);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->course_id = $request->course;

        if (!empty($request->password)) {
            $student->password = bcrypt($request->password);
        }

        $student->save();

        return response()->json(['status' => true, 'message' => 'Student updated successfully']);
    }


    public function deleteStudent($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $student = Students::find($id);
        if (!$student) {
            return response()->json(['status' => false, 'message' => 'Student not found'], 404);
        }
        $student->delete();
        return response()->json(['status' => true, 'message' => 'Student deleted successfully!']);
    }



}
