@extends('layouts.user')
@section('content')

    <h4>My Students</h4>
    <form >
            <div class="input-group mb-3">

        <input type="search" class="form-control" placeholder="Find user here" name="search" value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Search</button>
    </div>
        </form>
    <table class="table ">
        <tr>
            <td style="width:10%">
                Student Id
            </td>
            <td>
                Student Name
            </td>
            <td>
                Student Email
            </td>
            <td>
                Grade
            </td>
            <td>
                Student Password
            </td>
            <td>
                Student DOB
            </td>

        </tr>
        @forelse ($myStudents as $row)
            <tr>
                <td>
                    {{$row->student_id}}
                </td>
                <td>
                    {{$row->column_a}} {{$row->column_b}}
                </td>
                <td>
                    {{$row->column_e}}
                </td>
                <td>
                    {{$row->column_d}}
                </td>
                <td>
                    {{$row->column_f}}
                </td>
                <td>
                    {{$row->column_g}}
                </td>
            </tr>
        @empty
            <td></td>
            <td>No Students</td>
        @endforelse
    </table>
    {{ $myStudents->links('pagination::simple-bootstrap-5') }}
@endsection
