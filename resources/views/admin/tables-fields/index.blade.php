@extends('layouts.admin')

@section('content')
    @include('admin.tables-fields._modal_upload_file')
    <div class="row">
        <div class="col-md-12">
            @if (session('message'))
                <h2 class="alert alert-success"  >{{ session('message') }},</h2>
            @endif
            @if (session('error-message'))
                <h2 class="alert alert-warning"  >{{ session('error-message') }},</h2>
            @endif
            <div class="card">
                <div class="card-header">
                    <h4>Tables
                        <a  class="btn btn-warning btn-sm float-end"  href="{{ url('admin/table-def/create') }}">Add Table</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Table Name</th>
                                <th>Last Upload</th>
                                <th>Rows</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tables as $table)
                            @php
                                $tableInfo = App\Models\UploadFilesLog::getLastUploadInfo($table->cycle_id,$table->id);
                            @endphp
                            <tr>
                                <th>{{ $table->id}}</th>
                                <th>{{ $table->table_name}}</th>
                                <th>{{ $tableInfo->created_at ?? ""}}</th>
                                <th>{{ $tableInfo->total_records ?? ""}}</th>
                                <th>
                                    @if ($table->is_system == 0)
                                    <a class="btn btn-primary btn-sm" href="{{ url('/admin/table-def/' . $table->id . '/edit') }}">Edit</a>
                                    @endif
                                    <a class="btn btn-warning btn-sm" href="{{ url('/admin/field-def/' . $table->id . '/fields') }}">Fields</a>
                                    @if ($table->allow_upload == 1)
                                    <button class="btn btn-success btn-sm uploadTableRecordsButton" onclick="uploadTableRecordsButton({{$table->id}},'{{$table->table_name}}')">Upload</button>
                                    @else
                                    <a class="btn btn-info btn-sm " href="/admin/table-def/build-formulas/{{$table->id}}" >Formulas</a>
                                    @endif
                                </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('script')
    <script>
        function uploadTableRecordsButton(tableId, tableName) {
            $("#tableName").html(tableName);
            $("#tableId").val(tableId);
            $("#UploadTableRecords").modal('show');
        }
        function processUpload() {

            var file_data = $('#fileToUpload').prop('files')[0];
            var form_data = new FormData();
            form_data.append('file_to_upload', file_data);
            form_data.append('table_id', $('#tableId').val());
            form_data.append('_token', '{{ csrf_token() }}');
            $("#buttonsToProcess").hide();
            $("#waitMessage").show();
            $.ajax({
                type: 'post',
                url: '/admin/table-def/upload',
                enctype: 'multipart/form-data',
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                success: function (res) {
                    $('#fileToUpload').val('');
                    $("#buttonsToProcess").show();
                    $("#waitMessage").hide();
                    $("#UploadTableRecords").modal('hide');
                    swal({
                        title: "Upload Completed!",
                        text: "Your file was processed successfully",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Ok",
                    }).then((result) => {
                        if (result) {
                            console.log("here");
                            window.location.href = "/admin/table-def"
                        }
                    });
                },
                error: function (request, status, error) {
                    $("#buttonsToProcess").show();
                    $("#waitMessage").hide();
                    var response = JSON.parse(request.responseText);
                    swal({
                        title: "Upload Error!",
                        text: response.message,
                        icon: "error"
                    });
                }
            });
        }
    </script>
@endpush
