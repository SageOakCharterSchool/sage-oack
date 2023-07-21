@extends('layouts.admin')

@section('content')

<div class="container">
    <div class="row">
        @foreach (config('constants.tables') as $table)
            @if (($table == 'student_lists' && !$studentListhasRecords) || ($studentListhasRecords))
                    <div class="col-6 ">
                        <div class=" card m-2 border border-warning" style="height: 200px; ">
                            <div class="card-header">
                                Tab: {{$table}}
                            </div>
                            <div class="card-body">
                                @if(Session::has('errorMessage_' . $table))
                                    <div class="alert alert-danger" style="max-height: 80px; overflow-y: scroll;">
                                        <p>The following errors were found processing Tab <u><b>{{$table}}</b></u></p>
                                        @foreach (Session::get('errorMessage_' . $table) as $error)
                                            <p>
                                                <small>{{ $error }}</small>
                                            </p>
                                        @endforeach
                                    </div>
                                @endif
                                @if(Session::has('successMessage_' . $table))
                                    <div class="alert alert-success" style="max-height: 80px; overflow-y: scroll;">
                                        <p>The following was the result processing Tab <u><b>{{$table}}</b></u></p>
                                        @foreach (Session::get('successMessage_' . $table) as $error)
                                            <p>
                                                <small>{{ $error }}</small>
                                            </p>
                                        @endforeach
                                    </div>
                                @endif
                                <form action="start-process-file" method="post" >
                                    @csrf
                                    <div class="text-center">
                                        @if (App\Models\FileUploads::checkForFileToUpload($table))
                                            <p class="card-text">
                                                <span class="badge bg-success">File available to process</span>
                                            </p>
                                        @else
                                            <p class="card-text">
                                                <span class="badge bg-warning">No File available to process</span>
                                            </p>
                                        @endif

                                        @if (App\Models\FileUploads::checkForFileToUpload($table))
                                            <button type="submit" class="btn btn-warning btn-sm protectMe">Process File</button>
                                            <input type="hidden" name="my_table_name" id="my_table_name" value="{{$table}}">
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

            @endif
        @endforeach
    </div>
</div>



@endsection
