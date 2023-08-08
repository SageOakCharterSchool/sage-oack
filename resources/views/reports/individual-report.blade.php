@extends('layouts.admin')

@section('content')
    @if ($isConsolidated == "N")
        <a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
    @endif
    {!! $html !!}
@endsection
