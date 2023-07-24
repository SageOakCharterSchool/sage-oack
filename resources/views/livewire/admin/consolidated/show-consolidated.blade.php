<div>

    <div class="row">
        <div class="col-md-12">
            @if (session('message'))
                <h2 class="alert alert-success"  >{{ session('message') }},</h2>
            @endif

            <div class="card">
                <div class="card-header">
                    <h4>Consolidated
                        <a  class="btn btn-warning btn-sm float-end" target="_blank"  href="{{ url('admin/generate-consolidated-report') }}">Generate Report</a>
                    </h4>
                </div>


                <div class="card-body" style="overflow: scroll">
                    <div class="input-group mb-3 mt-3">
                        <input type="text" class="form-control" wire:model="search" placeholder="Type Student Id/Student Name">
                        <button class="btn btn-outline-secondary protectMeShort" type="button" id="button-addon2">Search</button>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                @foreach ($headers as $header)
                                    @if (
                                        $header->Field == 'created_at' ||
                                        $header->Field == 'updated_at' ||
                                        $header->Field == 'student_id' ||
                                        $header->Field == 'created_by'
                                    )
                                        @php
                                            continue;
                                        @endphp
                                    @endif
                                    <th>
                                        @if (empty($header->Comment))
                                            {{$header->Field}}
                                        @else
                                            {{$header->Comment}}
                                        @endif
                                    </th>
                                @endforeach
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)

                            <tr>
                                @foreach ($headers as $header)
                                @if (
                                            $header->Field == 'created_at' ||
                                            $header->Field == 'updated_at' ||
                                            $header->Field == 'student_id' ||
                                            $header->Field == 'created_by'
                                        )
                                        @php
                                            continue;
                                        @endphp
                                        @endif
                                    <th>
                                        @if ($header->Field == 'column_b' || $header->Field == 'column_c')
                                        {!! trim(decrypt($row->{$header->Field})) !!}
                                        @else
                                        {!! trim($row->{$header->Field}) !!}
                                        @endif
                                        <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                            @if ($header->Field == 'id')
                                                <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Report
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item protectMeShort" target="_blank" href="{{ url('/admin/generate-individual-report/' . $row->id ) }}">Report</a></li>
                                                </ul>
                                                </div>
                                            @endif

                                          </div>

                                    </th>
                                @endforeach
                                <th>
                                    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">

                                        <div class="btn-group" role="group">
                                          <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            Report
                                          </button>
                                          <ul class="dropdown-menu">
                                            <li><a class="dropdown-item protectMeShort" target="_blank" href="{{ url('/admin/generate-individual-report/' . $row->id ) }}">Report </a></li>
                                          </ul>
                                        </div>
                                      </div>

                                </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-2 d-flex align-items-center justify-content-center">
                        {{ $rows->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
