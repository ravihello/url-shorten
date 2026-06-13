<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<x-app-layout>

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header">
                    <h4 class="mb-0">Generate Short URL</h4>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('member.shorturls.store') }}">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Original URL
                            </label>

                            <input type="url"
                                   name="original_url"
                                   class="form-control"
                                   placeholder="https://example.com"
                                   value="{{ old('original_url') }}"
                                   required>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ url()->previous() }}"
                               class="btn btn-secondary">
                                Back
                            </a>

                            <button type="submit"
                                    class="btn btn-primary">
                                Generate Short URL
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>