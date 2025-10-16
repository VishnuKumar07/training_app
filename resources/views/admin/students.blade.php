@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

    <div class="container mt-5">
        <div class="p-4 shadow-lg card" style="border-radius: 15px;">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h3 class="mb-0" style="color: #2575fc;">Student List</h3>
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Student
                </a>
            </div>

            <table id="studentTable" class="table text-center table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
        <div class="modal-dialog">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentModalLabel">Add Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name">
                        <span class="text-danger" id="name_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email">
                        <span class="text-danger" id="email_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone">
                        <span class="text-danger" id="phone_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password<span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password">
                        <span class="text-danger" id="password_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="course" class="form-label">Course<span class="text-danger">*</span></label>
                        <select id="course" name="course" class="form-select" required>
                            <option value="">Select Course</option>
                            @foreach ($getcourses as $course)
                                <option value="{{ $course->id }}">{{ $course->course }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger" id="course_error"></span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" id="save_student" class="btn btn-primary">Save Student</button>
                    <div class="loader" style="display:none;"></div>
                </div>
            </div>

        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            let table = $('#studentTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: "{{ route('students.data') }}",
                columns: [{
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'phone'
                    },
                    {
                        data: 'course'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return `
                        <button class="btn btn-sm btn-warning editStudent" data-id="${row.id}">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger deleteStudent" data-id="${row.id}">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    `;
                        }
                    }
                ]
            });


            $("#save_student").click(function() {
                let name = $("#name").val();
                let email = $("#email").val();
                let phone = $("#phone").val();
                let password = $("#password").val();
                let course = $("#course").val();

                let id = $(this).data('id') || null;
                let url = id ? '/students/update/' + id : "{{ route('students.create') }}";
                let type = id ? 'PUT' : 'POST';
                let btnText = id ? 'Update Student' : 'Save Student';

                if (name == '') {
                    $("#name_error").text("Please enter your name");
                    return
                } else {
                    $("#name_error").text("");
                }

                if (email == '') {
                    $("#email_error").text("Please enter your email");
                    return
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    $("#email_error").text("Please enter a valid email");
                    return
                } else {
                    $("#email_error").text("");
                }

                if (phone == '') {
                    $("#phone_error").text("Please enter your phone number");
                    return
                } else if (!/^[0-9]{10}$/.test(phone)) {
                    $("#phone_error").text("Please enter a valid 10-digit phone number");
                    return
                } else {
                    $("#phone_error").text("");
                }


                if (password == '') {
                    $("#password_error").text("Please enter your password");
                    return
                } else if (password.length < 6) {
                    $("#password_error").text("Password must be at least 6 characters");
                    return
                } else {
                    $("#password_error").text("");
                }


                if (course == '') {
                    $("#course_error").text("Please select a course");
                    return
                } else {
                    $("#course_error").text("");
                }

                $(".loader").show();
                $("#save_student").hide();

                $.ajax({
                    url: url,
                    type: type,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        name: name,
                        email: email,
                        phone: phone,
                        password: password,
                        course: course
                    },
                    success: function(response) {
                        $(".loader").hide();
                        $("#save_student").show();

                        if (response.status) {
                            $('#studentModal').modal('hide');
                            $("#name, #email, #phone, #password, #course").val('');
                            $('#save_student').removeData('id').text('Save Student');
                            table.ajax.reload();
                            Swal.fire('Success', response.message, 'success');
                        } else {
                            Swal.fire('Error', response.message || "Something went wrong",
                                'error');
                        }
                    },
                    error: function(xhr) {
                        $(".loader").hide();
                        $("#save_student").show();

                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            if (errors.name) $("#name_error").text(errors.name[0]);
                            if (errors.email) $("#email_error").text(errors.email[0]);
                            if (errors.phone) $("#phone_error").text(errors.phone[0]);
                            if (errors.course) $("#course_error").text(errors.course[0]);
                        } else {
                            Swal.fire('Error', 'Something went wrong. Try again.', 'error');
                        }
                    }
                });
            });

            $(document).on('click', '.editStudent', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: '/students/edit/' + id,
                    type: 'GET',
                    success: function(response) {
                        if (response.status) {
                            let student = response.data;
                            $("#studentModal").modal('show');
                            $("#studentModalLabel").text("Edit Student");
                            $("#name").val(student.name);
                            $("#email").val(student.email);
                            $("#phone").val(student.phone);
                            $("#course").val(student.course_id);
                            $("#password").val('');
                            $(".password-field").hide();
                            $("#save_student").data('id', student.id).text('Update Student');
                        } else {
                            Swal.fire('Error', 'Unable to fetch student data.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Something went wrong.', 'error');
                    }
                });
            });

            $(document).on('click', '.deleteStudent', function() {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/students/delete/' + id,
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
                                        'Unable to delete student', 'error');
                                }
                            },
                            error: function() {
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
