<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

use function Ramsey\Uuid\v1;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('admin.course');
    }

    public function getData(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $courses = Course::select('id', 'course', 'created_at')->get();
        return response()->json(['data' => $courses]);
    }

    public function createCourse(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'course' => 'required|string|max:255',
        ]);

        $existingCourse = Course::where('course', $request->course)->first();
        if ($existingCourse) {
            return response()->json([
                'status' => false,
                'message' => 'Course already exists.'
            ]);
        }

        $course = Course::create([
            'course' => $request->course,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Course created successfully.',
            'data' => $course
        ]);
    }

    public function editCourse($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $editcourse = Course::find($id);

        if ($editcourse) {
            return response()->json([
                'status' => true,
                'message' => 'Data fetched successfully',
                'data' => $editcourse
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Course not found'
            ], 404);
        }
    }


    public function updateCourse(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'course' => 'required|string|max:255',
        ]);

        try {
            $course = Course::findOrFail($id);
            $course->course = $request->course;
            $course->save();

            return response()->json(['status' => true, 'message' => 'Course updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Unable to update course'], 500);
        }
    }


    public function deleteCourse($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        try {
            $course = Course::findOrFail($id);
            $course->delete();
            return response()->json([
                'status' => true,
                'message' => 'Course deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to delete course. Please try again.'
            ], 500);
        }
    }


}
