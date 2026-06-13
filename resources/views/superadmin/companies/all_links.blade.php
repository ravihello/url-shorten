<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<x-app-layout>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>All Short URLs</h2>

            <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-header">
                URL Listing
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr.</th>
                            <th>Long URL</th>
                            <th>Short URL</th>
                            <th>Hits</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($allLinks) && count($allLinks) > 0)
                            @foreach($allLinks as $key => $url)
                                <tr>
                                    <td>
                                        {{  $key + 1}}
                                    </td>

                                    <td>
                                        <a href="{{ $url->original_url }}" target="_blank"> {{ Str::limit($url->original_url, 50) }}</a>
                                    </td>

                                    <td>
                                        <a href="{{ url($url->short_code) }}" target="_blank">
                                        {{ url($url->short_code) }}</a>
                                    </td>
                                    <td> {{ $url->total_hits ?? 0 }} </td>

                                    <td>
                                        {{ $url->created_at->format('d M Y h:i A') }}
                                    </td>
                                </tr>
                            @endforeach
                        @else 
                            <tr>
                                <td colspan="5" class="text-center">
                                    No URLs Found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <div class="d-flex justify-content-end">
                    {{ $allLinks->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

