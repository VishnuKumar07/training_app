@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('students.index') }}" style="text-decoration: none;">
                    <div class="text-white shadow-lg card card-dashboard"
                        style="background: linear-gradient(135deg, #2575fc, #6a82fb); border-radius: 15px; height: 180px;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">Students</h5>
                                <h2 class="fw-bold">{{ $studentsCount }}</h2>
                            </div>
                            <i class="bi bi-person-plus fs-1"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="{{ route('courses.index') }}" style="text-decoration: none;">
                    <div class="text-white shadow-lg card card-dashboard"
                        style="background: linear-gradient(135deg, #28a745, #71dd8a); border-radius: 15px; height: 180px;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">Courses</h5>
                                <h2 class="fw-bold">{{ $courseCount }}</h2>
                            </div>
                            <i class="bi bi-book-fill fs-1"></i>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-6 col-lg-3">
                <a href="{{ route('trainers.index') }}" style="text-decoration: none;">
                    <div class="text-white shadow-lg card card-dashboard"
                        style="background: linear-gradient(135deg, #ffc107, #ffdd6b); border-radius: 15px; height: 180px;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">Trainer</h5>
                                <h2 class="fw-bold">{{ $alltrainer }}</h2>
                            </div>
                            <i class="bi bi-calendar-event-fill fs-1"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="{{ route('student.opt') }}" style="text-decoration: none;">
                    <div class="text-white shadow-lg card card-dashboard"
                        style="background: linear-gradient(135deg, #dc3545, #ff6b6b); border-radius: 15px; height: 180px;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">Opt In/Out</h5>
                                <h2 class="fw-bold">{{ $allstudenttrainer }}</h2>
                            </div>
                            <i class="bi bi-check2-square fs-1"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>


        <div class="mt-5 text-center">
            <h4>Welcome to the Admin Dashboard!</h4>
            <p class="text-muted">Manage your students, courses, trainings, and approvals all in one place with ease.</p>
        </div>
    </div>

    <style>
        .card-dashboard {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card-dashboard:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }
    </style>
@endsection
