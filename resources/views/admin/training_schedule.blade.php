@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mt-5">
        <div class="p-4 shadow-lg card" style="border-radius: 15px;">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h3 class="mb-0" style="color: #2575fc;">Training Schedule</h3>
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#trainingscheduleModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Training Schedule
                </a>
            </div>

            <table id="trainingscheduleTable" class="table text-center table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>S.No</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Trainer</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Venue</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="trainingscheduleModal" tabindex="-1" aria-labelledby="trainingscheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="trainingscheduleModalLabel">Add Training Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="student" class="form-label">Student <span class="text-danger">*</span></label>
                        <select id="student" name="student" class="form-select">
                            <option value="">Select Student</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger" id="student_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="course" class="form-label">Course <span class="text-danger">*</span></label>
                        <select id="course" name="course" class="form-select">
                            <option value="">Select Course</option>
                            @foreach ($allcourses as $allcourse)
                                <option value="{{ $allcourse->id }}">{{ $allcourse->course }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger" id="course_error"></span>
                    </div>


                    <div class="mb-3">
                        <label for="trainer" class="form-label">Trainer <span class="text-danger">*</span></label>
                        <select id="trainer" name="trainer" class="form-select">
                            <option value="">Select Trainer</option>
                            @foreach ($alltrainers as $trainer)
                                <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger" id="trainer_error"></span>
                    </div>


                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="start_date" name="start_date">
                        <span class="text-danger" id="start_date_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                        <span class="text-danger" id="end_date_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="venue" class="form-label">Venue <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="venue" name="venue">
                        <span class="text-danger" id="venue_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select">
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                        <span class="text-danger" id="status_error"></span>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="save_training" class="btn btn-primary">Save Schedule</button>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            let table = $('#trainingscheduleTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: "{{ route('trainingschedules.data') }}",
                columns: [{
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
                    },
                    {
                        data: 'student_name'
                    },
                    {
                        data: 'course_name'
                    },
                    {
                        data: 'trainer_name'
                    },
                    {
                        data: 'start_date'
                    },
                    {
                        data: 'end_date'
                    },
                    {
                        data: 'venue'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return `
                    <button class="btn btn-sm btn-warning editTraining" data-id="${row.id}">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger deleteTraining" data-id="${row.id}">
                        <i class="bi bi-trash"></i> Delete
                    </button>`;
                        }
                    }
                ]
            });

            $("#save_training").click(function() {
                let id = $(this).data('id') || null;
                let url = id ? '/trainingschedules/update/' + id :
                    "{{ route('trainingschedules.create') }}";
                let type = id ? 'PUT' : 'POST';

                let data = {
                    student: $("#student").val(),
                    course: $("#course").val(),
                    trainer: $("#trainer").val(),
                    start_date: $("#start_date").val(),
                    end_date: $("#end_date").val(),
                    venue: $("#venue").val(),
                    status: $("#status").val(),
                };

                $.ajax({
                    url: url,
                    type: type,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: data,
                    success: function(response) {
                        if (response.status) {
                            $('#trainingscheduleModal').modal('hide');
                            $("#save_training").removeData('id').text('Save Schedule');
                            $("#student, #course, #trainer, #start_date, #end_date, #venue, #status")
                                .val('');
                            table.ajax.reload();
                            Swal.fire('Success', response.message, 'success');
                        } else {
                            Swal.fire('Error', response.message || 'Something went wrong',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            $("#student_error").text(errors.student ? errors.student[0] : '');
                            $("#course_error").text(errors.course ? errors.course[0] : '');
                            $("#trainer_error").text(errors.trainer ? errors.trainer[0] : '');
                            $("#start_date_error").text(errors.start_date ? errors.start_date[
                                0] : '');
                            $("#end_date_error").text(errors.end_date ? errors.end_date[0] :
                                '');
                            $("#venue_error").text(errors.venue ? errors.venue[0] : '');
                            $("#status_error").text(errors.status ? errors.status[0] : '');
                        }
                    }
                });
            });

            $(document).on('click', '.editTraining', function() {
                let id = $(this).data('id');
                $.get('/trainingschedules/edit/' + id, function(response) {
                    if (response.status) {
                        let s = response.schedule;
                        $("#student").val(s.student_id);
                        $("#course").val(s.course_id);
                        $("#trainer").val(s.trainer_id);
                        $("#start_date").val(s.start_date);
                        $("#end_date").val(s.end_date);
                        $("#venue").val(s.venue);
                        $("#status").val(s.status);
                        $("#save_training").text('Update Schedule').data('id', s.id);
                        $('#trainingscheduleModal').modal('show');
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                });
            });
            
            $(document).on('click', '.deleteTraining', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/trainingschedules/delete/' + id,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.status) {
                                    table.ajax.reload();
                                    Swal.fire('Deleted!', response.message, 'success');
                                } else {
                                    Swal.fire('Error', response.message ||
                                        'Unable to delete schedule', 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Error', 'Something went wrong. Try again.',
                                    'error');
                            }
                        });
                    }
                });
            });

        });
    </script>
@endpush
