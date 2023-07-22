@if (Auth::user()->role_as == 1)
    @extends('layouts.admin')
@else
    @extends('layouts.user')
@endif
@section('content')
<a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
    @if ($isConsolidated == "Y")
        {!! $html !!}
    @else
        @include('reports/_individual-report')
    @endif
@endsection
