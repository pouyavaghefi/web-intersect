@extends('services.file-manager.layouts.master')

@section('wrapper')
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Upload File</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('file-manager.upload.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Choose file</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-cloud-arrow-up me-2"></i> Upload
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: '@foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach'.replace(/'/g, "\\'"),
                });
            });
        </script>
    @endif

    @if(session('message'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'success',
                    title: @json(session('title', 'Uploaded!')),
                    text: @json(session('message')),
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
@endsection
