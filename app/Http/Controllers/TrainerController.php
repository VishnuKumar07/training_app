<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TrainerController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('admin.trainer');
    }

    public function getData(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $trainers = Trainer::all();
        return response()->json(['data' => $trainers]);
    }

    public function createTrainer(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:trainers,email',
            'phone' => 'required|digits:10|unique:trainers,phone',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $trainer = Trainer::create([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Trainer added successfully!',
            'trainer' => $trainer
        ], 200);
    }



    public function editTrainer($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $trainer = Trainer::find($id);
        if (!$trainer) {
            return response()->json(['status' => false, 'message' => 'Trainer not found']);
        }
        return response()->json(['status' => true, 'trainer' => $trainer]);
    }


    public function updateTrainer(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $trainer = Trainer::find($id);
        if (!$trainer) {
            return response()->json(['status' => false, 'message' => 'Trainer not found']);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:trainers,email,' . $id,
            'phone' => 'required|unique:trainers,phone,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        $trainer->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Trainer updated successfully!',
            'trainer' => $trainer
        ]);
    }

    public function deleteTrainer($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        try {
            $course = Trainer::findOrFail($id);
            $course->delete();
            return response()->json([
                'status' => true,
                'message' => 'Trainer deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to Trainer. Please try again.'
            ], 500);
        }
    }

}
