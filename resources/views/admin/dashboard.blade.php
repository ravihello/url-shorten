<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<x-app-layout>

<div class="container mt-4">

    <div class="card shadow mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Short URLs</h4>

            <a href="{{ route('admin.shorturls.create') }}"
               class="btn btn-primary">
                Generate URL
            </a>
        </div>

        <div class="card-body">

            <table class="table table-striped table-bordered">

                <thead>
                    <tr>
                        <th>Sr</th>
                        <th>Original URL</th>
                        <th>Short Code</th>
                        <th>Hits</th>
                        <th>Created By</th>

                    </tr>
                </thead>

                <tbody>
                    
                @if(isset($shortUrls) && count($shortUrls) > 0 )
                @foreach($shortUrls as $k => $url)

                    <tr>
                        <td>{{ $k + 1 }}</td>
                        <td> <a href="{{ $url->original_url }}" target="_blank"> {{ Str::limit($url->original_url, 40) }}</a> </td>
                        <td><a href="{{url('s/'.$url->short_code)}}" target="_blank">{{url('s/'.$url->short_code)}}</a></td>
                        <td>{{$url->total_hits}}</td>
                        <td>{{ $url->user->name }}</td>
                    </tr>
                @endforeach 
                  @else
                    <tr>
                        <td colspan="4" class="text-center">
                            No URLs Found
                        </td>
                    </tr>
                @endif 

                </tbody>

            </table>

        </div>

    </div>

    <!-- User Card -->
    <div class="card shadow">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Company Users</h4>

            <a href="{{ route('admin.users.create') }}"
               class="btn btn-success">
                Add User
            </a>

        </div>

        <div class="card-body">

            <table class="table table-striped table-bordered">

                <thead>
                    <tr>
                        <th>Sr.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($users as $key => $user)

                    <tr>

                        <td>{{ $key + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            {{ $user->getRoleNames()->first() }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No Users Found
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>