
<style>
     .page-break {
        page-break-after: always;
    }
    table {
            font-size:10px;
    }
    th, td {
       border: 1px solid;
    }

</style>
<div class="container page-break" style="margin-left:10px;margin-top:10px;">

    <div class="row text-center">
        <h2>Student Information Report</h2>
    </div>
    @include('reports._individual-report-v2-01')
    @include('reports._individual-report-v2-02')
    @include('reports._individual-report-v2-03')
    @include('reports._individual-report-v2-04')

</div>
@push('css')
@endpush
