<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<x-app-layout>
    <div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>My URLs</h2>

        <a href="{{ route('member.shorturls.create') }}"
           class="btn btn-primary">
            Generate Short URL
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">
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
                    @if(isset($urls) && count($urls) > 0)
                        @foreach($urls as $key => $url)
                            <tr>
                                <td>{{  $key+1 }}</td>

                                <td>
                                    <a href="{{ $url->original_url }}" target="_blank">
                                        {{ Str::limit($url->original_url, 60) }}
                                    </a>
                                </td>

                                <td>
                                    <a href="{{ url('s/'.$url->short_code) }}" target="_blank">
                                        {{ url('s/'.$url->short_code) }}
                                    </a>
                                </td>

                                <td>{{ $url->total_hits ?? 0 }}</td>

                                <td>{{ $url->created_at->format('d M Y') }}</td>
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

            {{ $urls->links() }}

        </div>
    </div>

</div>
</x-app-layout>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>