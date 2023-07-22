@if (Auth::user()->role_as == 1)
    @extends('layouts.admin')
@else
    @extends('layouts.user')
@endif
@section('content')

    <h4>Reports Repository</h4>
    <table>
        <tr>
            <td style="width: 85%">
                Consolidated Report
            </td>
            <td class="text-center">
                <a href="/admin/generate-consolidated-report" class="btn btn-primary btn-sm text-center">Consolidated Report</a>
            </td>
        </tr>
    </table>

@endsection
