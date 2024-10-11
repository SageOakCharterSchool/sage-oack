@extends('layouts.admin')

@section('content')
    @if ($isConsolidated == "N")
        <a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
    @endif
    <a class="btn btn-warning float-end" href="/admin/consolidate-view">Back</a>
    {!! $html !!}
@endsection
