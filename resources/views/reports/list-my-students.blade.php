@extends('layouts.user')
@section('content')

    <h4>My Students</h4>
    <table class="table ">
        <tr>
            <td style="width:10%">
                Student Id
            </td>
            <td>
                Student Name
            </td>

        </tr>
        @forelse ($myStudents as $row)
            <tr>
                <td>
                    {{$row->student_id}}
                </td>
                <td>
                    {{$row->column_f}} {{$row->column_g}}
                </td>
            </tr>
        @empty
            <td></td>
            <td>No Students</td>
        @endforelse
    </table>

@endsection
