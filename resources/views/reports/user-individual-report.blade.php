@include('layouts.user')
@section('content')

    @if ($isConsolidated == "Y")
        {!! $html !!}
    @else
        <a class="btn btn-primary" href="{{ $url }}">Export to PDF</a>
        @include('reports/_individual-report')
    @endif


@endsection

