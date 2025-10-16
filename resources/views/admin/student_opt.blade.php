@extends('layouts.admin')
@section('title', 'Student Training Opt In/Out')
@section('content')
    <div class="container mt-5">
        <div class="p-4 shadow-lg card">
            <h3>Student Training Opt In / Out</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Training</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $schedule)
                        @php
                            $status = $studentTraining[$schedule->id]->status ?? 'opted_out';
                        @endphp
                        <tr>
                            <td>{{ $schedule->student->name ?? 'N/A' }}</td>
                            <td>{{ $schedule->course->course ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $status == 'opted_in' ? 'success' : 'secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
@endsection
