@extends('layouts.admin')

@section('content')
    <div class="mt-2" style="margin-bottom:150px">
        @include("layouts.includes.admin._messages")
        <div class="card" style="min-height: 10rem">
            <div class="card-header">
                Upload Chrome Tracking Info
            </div>
            <div class="card-body">
                <form action="/admin/process-upload-tracking" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="formFile" class="form-label">Upload your file</label>
                        <input class="form-control" type="file" id="file_upload" name="file_upload">
                    </div>
                    <button type="submit" class="btn btn-primary float-end">Upload</button>
                </form>
            </div>
        </div>
    </div>
@endsection
