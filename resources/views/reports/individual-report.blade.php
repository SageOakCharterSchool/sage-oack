@if (Auth::user()->role_as == 1)
    @extends('layouts.admin')
@else
    @extends('layouts.user')
@endif
@section('content')

    @if ($isConsolidated == "Y")
        {!! $html !!}
    @else
        <a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
        @include('reports/_individual-report')
    @endif
@endsection
