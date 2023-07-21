@extends('layouts.admin')
@section('content')
<a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
    @if ($isConsolidated == "Y")
        {!! $html !!}
    @else
        @include('reports/_individual-report')
    @endif
@endsection
