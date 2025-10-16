@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mt-5">
        <div class="p-4 shadow-lg card" style="border-radius: 15px;">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h3 class="mb-0" style="color: #2575fc;">Trainer List</h3>
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#trainerModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Trainer
                </a>
            </div>

            <table id="trainerTable" class="table text-center table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="trainerModal" tabindex="-1" aria-labelledby="trainerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="trainerModalLabel">Add Trainer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name">
                        <span class="text-danger" id="name_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email">
                        <span class="text-danger" id="email_error"></span>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone">
                        <span class="text-danger" id="phone_error"></span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" id="save_trainer" class="btn btn-primary">Save Trainer</button>
                    <div class="loader" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            let table = $('#trainerTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: "{{ route('trainers.data') }}",
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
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
                        data: null,
                        render: function(data, type, row) {
                            return `
                        <button class="btn btn-sm btn-warning editTrainer" data-id="${row.id}">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger deleteTrainer" data-id="${row.id}">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    `;
                        }
                    }
                ]
            });

            $("#save_trainer").click(function() {
                let id = $(this).data('id') || null;
                let url = id ? '/trainers/update/' + id : "{{ route('trainers.create') }}";
                let type = id ? 'PUT' : 'POST';

                let name = $("#name").val();
                let email = $("#email").val();
                let phone = $("#phone").val();

                if (name == '') {
                    $("#name_error").text("Please enter trainer name");
                    return;
                } else {
                    $("#name_error").text("");
                }

                if (email == '') {
                    $("#email_error").text("Please enter trainer email");
                    return;
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    $("#email_error").text("Please enter a valid email");
                    return;
                } else {
                    $("#email_error").text("");
                }

                if (phone == '') {
                    $("#phone_error").text("Please enter trainer phone");
                    return;
                } else if (!/^[0-9]{10}$/.test(phone)) {
                    $("#phone_error").text("Please enter a valid 10-digit phone number");
                    return;
                } else {
                    $("#phone_error").text("");
                }

                $(".loader").show();
                $("#save_trainer").hide();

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
                    },
                    success: function(response) {
                        $(".loader").hide();
                        $("#save_trainer").show();

                        if (response.status) {
                            $('#trainerModal').modal('hide');
                            $("#name, #email, #phone").val('');
                            $("#save_trainer").removeData('id').text('Save Trainer');
                            table.ajax.reload();
                            Swal.fire('Success', response.message, 'success');
                        } else {
                            Swal.fire('Error', response.message || "Something went wrong",
                                'error');
                        }
                    },
                    error: function(xhr) {
                        $(".loader").hide();
                        $("#save_trainer").show();

                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            if (errors.name) $("#name_error").text(errors.name[0]);
                            if (errors.email) $("#email_error").text(errors.email[0]);
                            if (errors.phone) $("#phone_error").text(errors.phone[0]);
                        } else if (xhr.responseJSON?.message) {
                            Swal.fire('Error', xhr.responseJSON.message, 'error');
                        } else {
                            Swal.fire('Error', 'Something went wrong. Try again.', 'error');
                        }
                    }
                });
            });


            $(document).on('click', '.editTrainer', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: '/trainers/edit/' + id,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.status) {
                            let trainer = response.trainer;
                            $("#name").val(trainer.name);
                            $("#email").val(trainer.email);
                            $("#phone").val(trainer.phone);
                            $("#save_trainer").text('Update Trainer').data('id', trainer.id);
                            $('#trainerModal').modal('show');
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Unable to fetch trainer data.', 'error');
                    }
                });
            });


            $(document).on('click', '.deleteTrainer', function() {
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
                            url: '/trainers/delete/' + id,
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
                                        'Unable to delete trainer', 'error');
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
