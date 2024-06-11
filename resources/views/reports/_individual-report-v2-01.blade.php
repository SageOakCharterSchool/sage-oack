    <div class="row">
        <table class="table" style="border: 1px solid black;border-collapse:collapse;" cellpadding="5" cellspacing="5">
            <tbody>
                <tr>
                    <th style="border: 1px solid black;">
                        {{-- last name --}} {{-- first name --}}
                        Student Name:  <span>{{($consolidate->column_b)  ?? ''}} {{($consolidate->column_c)  ?? ''}}</span>
                    </th>
                    <th style="border: 1px solid black;">
                        {{-- SSID --}}
                        SSID: {{($consolidate->column_a)  ?? ''  ?? ''}}
                    </th>
                    <th style="border: 1px solid black;">
                        {{-- Grade --}}
                        Grade: {{$consolidate->column_d  ?? ''}}
                    </th>
                    <th style="border: 1px solid black;">
                        {{-- SIS --}}
                        SIS: {{$consolidate->column_e  ?? ''}}
                    </th>
                    <th style="border: 1px solid black;">
                        {{-- Teacher --}}
                        Teacher: {{$consolidate->column_g  ?? ''}}
                    </th>
                    <th style="border: 1px solid black;">
                        {{-- Program --}}
                        Program: {{$student_list[0]->column_e  ?? ''}}
                    </th>
                </tr>
            </tbody>
        </table>
    </row>
