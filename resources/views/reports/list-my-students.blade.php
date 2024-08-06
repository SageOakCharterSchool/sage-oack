@extends('layouts.user')
@section('content')
    <h4>My Students</h4>

    <form>
        <div class="input-group mb-3">

            <input type="search" class="form-control" placeholder="Find user here" name="search"
                value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Search</button>
        </div>
    </form>
    <button class="btn btn-primary btn-sm float-end p-2" onclick="javascript:createStudentForm()">Create Students</button>
    <table class="table ">
        <tr>
            <td style="width:10%">
                Student Id
            </td>
            <td>
                Student Name
            </td>
            <td>
                Student Email
            </td>
            <td>
                Grade
            </td>
            <td>
                Student Password
            </td>
            <td>
                Student DOB
            </td>
            <td>
                Options
            </td>

        </tr>
        @forelse ($myStudents as $row)
            <tr>
                <td>
                    {{ $row->student_id }}
                </td>
                <td>
                    {{ $row->column_a }} {{ $row->column_b }}
                </td>
                <td>
                    {{ $row->column_e }}
                </td>
                <td>
                    {{ $row->column_d }}
                </td>
                <td>
                    {{ $row->column_f }}
                </td>
                <td>
                    {{ $row->column_g }}
                </td>
                <td>
                    <a class="btn btn-warning btn-sm"
                        href="javascript:changeUserPassword({{ $row->student_id }},'{{ $row->column_a }} {{ $row->column_b }}','{{ $row->column_f }}')">Change
                        Password</a>
                    <a class="btn btn-danger btn-sm" href="javascript:deleteUserAccount({{ $row->student_id }})">Delete
                        User</a>
                </td>
            </tr>
        @empty
            <td></td>
            <td>No Students</td>
        @endforelse
    </table>
    {{ $myStudents->links('pagination::simple-bootstrap-5') }}
    @include('reports._change_student_password_modal')
    @include('reports._create_students_modal')
@endsection
@push('script')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function changeUserPassword(sId, sName, sPass) {
            $('#studentIdToChange').html(sId);
            $('#studentNameToChange').html(sName);
            $('#studentPassword').val(sPass);
            var myModal = document.getElementById("studentChangePasswordModal");
            var modal = new bootstrap.Modal(myModal);
            modal.show();

        }

        function changeStudentPassword() {

            var data = {
                studentId: $('#studentIdToChange').html(),
                newPass: $('#studentPassword').val(),
            };
            $.ajax({
                type: "POST",
                url: '/admin/user/reset-student-password',
                data: data,
                success: function(response) {
                    console.log(response.msg);
                    Swal.fire({
                        title: "Sent!",
                        text: response.msg,
                        icon: "success"
                    });
                    closeChageStudentPassword();
                    window.location.href = '/admin/view-students?search=' + data.studentId;
                },
                error: function(error) {
                    Swal.fire({
                        title: "Error!",
                        text: error.responseJSON.msg,
                        icon: "error"
                    });
                }
            });
        }

        function deleteUserAccount(sId) {
            var data = {
                studentId: sId,
            };
            Swal.fire({
                title: "Sure to delete this Student ?",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes Delete "
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: '/admin/user/delete-student-account',
                        data: data,
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.msg,
                                icon: "success"
                            });
                            closeChageStudentPassword();
                            window.location.href = '/admin/view-students';
                        },
                        error: function(error) {
                            Swal.fire({
                                title: "Error!",
                                text: error.responseJSON.msg,
                                icon: "error"
                            });
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Account not deleted', '', 'info')
                }
            })
        }

        function closeChageStudentPassword() {
            $("#studentChangePasswordModal").modal('hide');
            $('.modal-backdrop').remove();
        }
        function closeCreateStudent() {
            $("#studentCreateModal").modal('hide');
            $('.modal-backdrop').remove();
        }

        function createStudentForm() {
            $('#teacher_id').val('');
            $('#student_id').val('');
            $('#student_first_name').val('');
            $('#student_last_name').val('');
            $('#student_email').val('');
            $('#student_grade').val('');
            $('#student_password').val('');
            $('#student_dob').val('');
            var myModal = document.getElementById("studentCreateModal");
            var modal = new bootstrap.Modal(myModal);
            modal.show();
        }
        function createStudent() {
            $(".createStudentValidation").removeClass('is-invalid')
            var data = {
                teacher_id: $('#teacher_id').val(),
                student_id: $('#student_id').val(),
                student_first_name: $('#student_first_name').val(),
                student_last_name: $('#student_last_name').val(),
                student_email: $('#student_email').val(),
                student_grade: $('#student_grade').val(),
                student_password: $('#student_password').val(),
                student_dob: $('#student_dob').val(),
            };
            $.ajax({
                type: "POST",
                url: '/admin/user/create-student-account',
                data: data,
                success: function(response) {
                    closeCreateStudent();
                    window.location.href = '/admin/view-students?search=' + data.student_id;
                },
                error: function(xhr) {
                    if (xhr.status == 422) {
                        var errors = xhr.responseJSON.errors;
                        var html = '<ul>';
                        $.each(errors, (key, error) => {
                            $("#"+key).addClass('is-invalid')
                            html += `<li>${error}</li>`;
                        });
                        html += '</ul>'
                    }
                    Swal.fire({
                        title: "Error!",
                        html: html,
                        icon: "error"
                    });
                }
            });

        }
    </script>
@endpush
