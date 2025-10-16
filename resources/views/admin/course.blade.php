@extends('layouts.admin')
@section('title', 'Courses')

@section('content')
    <div class="container mt-5">
        <div class="p-4 shadow-lg card" style="border-radius: 15px;">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h3 class="mb-0" style="color: #2575fc;">Courses List</h3>
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Course
                </a>
            </div>

            <table id="courseTable" class="table text-center table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>S.No</th>
                        <th>Course</th>
                        <th>Active</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="text-white modal-header bg-primary">
                    <h5 class="modal-title" id="courseModalLabel">Add New Course</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="course" class="form-label">Course Name<span class="text-danger">&nbsp;*</span></label>
                        <input type="text" name="course" id="course" class="form-control"
                            placeholder="Enter course name">
                        <span class="text-danger" id="course_error"></span>
                    </div>
                    <div class="text-center">
                        <button type="submit" id="save_course" class="btn btn-success">Save Course</button>
                        <div class="loader" style="display:none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#courseTable').DataTable({
                ajax: "{{ route('courses.data') }}",
                columns: [{
                        data: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'course'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return `
                    <button class="btn btn-sm btn-warning editCourse" data-id="${row.id}">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger deleteCourse" data-id="${row.id}">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                `;
                        }
                    }
                ],
            });


            $("#save_course").click(function() {
                let course = $("#course").val().trim();
                if (course == '') {
                    $("#course_error").text("Please enter a course");
                    return false;
                } else {
                    $("#course_error").text("");
                }

                let courseId = $(this).data('id');
                let url = courseId ? '/courses/update/' + courseId : "{{ route('courses.create') }}";
                let type = courseId ? 'PUT' : 'POST';
                let btnText = courseId ? 'Update Course' : 'Save Course';

                $(".loader").show();
                $("#save_course").hide();

                $.ajax({
                    url: url,
                    type: type,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        course: course
                    },
                    success: function(response) {
                        $(".loader").hide();
                        $("#save_course").show();
                        if (response.status) {
                            $('#courseModal').modal('hide');
                            $("#course").val('');
                            $('#save_course').removeData('id').text(
                                'Save Course');
                            table.ajax.reload();
                            Swal.fire('Success', response.message, 'success');
                        } else {
                            $("#course_error").text(response.message);
                        }
                    },
                    error: function(xhr) {
                        $(".loader").hide();
                        $("#save_course").show();
                        let errors = xhr.responseJSON.errors;
                        if (errors && errors.course) {
                            $("#course_error").text(errors.course[0]);
                        } else {
                            $("#course_error").text("Something went wrong.");
                        }
                    }
                });
            });

            $(document).on('click', '.deleteCourse', function() {
                let courseId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to delete this course?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/courses/delete/' + courseId,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.status) {
                                    Swal.fire(
                                        'Deleted!',
                                        'Course has been deleted.',
                                        'success'
                                    );

                                    $('#courseTable').DataTable().ajax.reload();
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            $(document).on('click', '.editCourse', function() {
                let courseId = $(this).data('id');

                $.ajax({
                    url: '/courses/edit/' + courseId,
                    type: 'GET',
                    success: function(response) {
                        if (response.status) {
                            $('#courseModalLabel').text('Edit Course');
                            $('#course').val(response.data.course);
                            $('#courseModal').modal('show');
                            $('#save_course').data('id', courseId).text('Update Course');
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Unable to fetch course data.', 'error');
                    }
                });
            });


        });
    </script>
@endpush
