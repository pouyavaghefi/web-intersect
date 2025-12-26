@extends('services.file-manager.layouts.master')

@section('wrapper')
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Make New Group</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('file-manager.groups.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Group Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter group name" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-plus me-2"></i> Create Group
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
                    title: @json(session('title', 'Success!')),
                    text: @json(session('message')),
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
@endsection
