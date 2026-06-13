<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<x-app-layout>

    <div class="container">
        <div class="d-flex justify-content-between mb-3">
            <h2>Companies</h2>

            <a href="{{ route('superadmin.companies.create') }}"
               class="btn btn-primary">
                Add New Company
            </a>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sr.</th>
                    <th>Company Name</th>
                    <th>Total Users</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $key => $company)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->users_count }}</td>
                        <td>{{ $company->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
         <div class="card mt-4"> 
            <div class="card-header d-flex justify-content-between align-items-center"> 
                <h5 class="mb-0">Recent Short URLs</h5> 
                <a href="{{ route('superadmin.urls.index') }}" class="btn btn-sm btn-primary"> View All </a>
             </div> 
             <div class="card-body"> 
                <table class="table table-bordered mb-0"> 
                    <thead> 
                        <tr>
                             <th>Long URL</th> 
                             <th>Short URL</th> 
                             <th>Hits</th> 
                        </tr>
                    </thead> 
                    <tbody>
                        @if(isset($allLinks) && count($allLinks) > 0)
                        @foreach($allLinks as $url) 
                        <tr> 
                            <td> <a href="{{ $url->original_url }}" target="_blank"> {{ Str::limit($url->original_url, 60) }} </a> </td> 
                            <td> <a href="{{ url('s/'.$url->short_code) }}" target="_blank"> {{ url('s/'.$url->short_code) }} </a> </td>
                             <td>{{ $url->total_hits ?? 0 }}</td> 
                        </tr> 
                        @endforeach
                        @else 
                         <tr>
                            <td colspan="3" class="text-center"> No URLs Found </td> 
                        </tr> 
                        @endif
                    </tbody>
                 </table> 
                </div> 
            </div>
    </div>


</x-app-layout>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>