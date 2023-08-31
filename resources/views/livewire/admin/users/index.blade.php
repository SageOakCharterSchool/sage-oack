<div>



    <div class="row">
        <div class="col-md-12">
            @if (session('message'))
                <h2 class="alert alert-success"  >{{ session('message') }},</h2>
            @endif
            <div class="card">
                <div class="card-header">
                    <h4>
                        Users
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Verified</th>
                                <th>Created</th>
                                <th>Last Login</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                            <tr>
                                <th>{{ $user->id}}</th>
                                <th>{{ $user->name}}</th>
                                <th>{{ $user->email}}</th>
                                <th>{{ (($user->role_as == 0) ? 'Student' : (($user->role_as == 2) ? 'Teacher' : 'Admin'))}}</th>
                                <th>{{ ($user->status == 0) ? 'Inactive' : 'Active'}}</th>
                                <th>{{ ($user->email_verified == 0) ? 'No' : 'Yes'}}</th>
                                <th>{{ $user->created_at}}</th>
                                <th>{{ $user->last_login}}</th>
                                <th>
                                    @if ($user->email_verified != 0)
                                        <a class="btn btn-primary btn-sm" href="{{ url('/admin/user/' . $user->id . '/edit') }}">Edit</a>
                                    @endif
                                </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-2 d-flex align-items-center justify-content-center">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    window.addEventListener('close-modal', event => {
        $("#deleteRecordModal").modal('hide');
    });
</script>
@endpush
