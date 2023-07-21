@extends('layouts.admin')
@section('content')
<a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
    @include('reports/_individual-report')
@endsection
