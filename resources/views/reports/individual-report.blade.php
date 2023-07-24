@extends('layouts.admin')

@section('content')
    <a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
    {!! $html !!}
@endsection
