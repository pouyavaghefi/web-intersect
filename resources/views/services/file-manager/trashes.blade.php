@extends('services.file-manager.layouts.master')

@section('wrapper')
    <div class="content">
        <div class="container py-4">

            <div class="content-title d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Trash</h4>
            </div>

            @if(count($privateFiles) > 0)
            <div class="mb-3">
                <button id="restore-selected" class="btn btn-success">
                    <i class="fas fa-reply"></i> Restore Selected
                </button>
                <button id="delete-selected" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete Selected Permanently
                </button>
            </div>
            @endif

            <!-- Hidden form for deleting multiple -->
            <form id="delete-multiple-form" method="POST" action="{{ route('file-manager.trashes.delete-multiple') }}" style="display:none;">
                @csrf
                @method('DELETE')
            </form>

            <div class="mb-4">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover mb-0">
                        <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Menu Item</th>
                            <th>Name</th>
                            <th>Size</th>
                            <th>Deleted At</th>
                            <th>Label</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php($menuCounter = 0)
                        @forelse($privateFiles as $file)
                            <tr data-file-id="{{ $file->upf_id }}">
                                <td>
                                    <input type="checkbox" name="selected_files[]" value="{{ $file->upf_id }}" class="file-checkbox">
                                </td>
                                <td>{{ ++$menuCounter }}<small> / ID: {{ $file->upf_id }}</small></td>
                                <td class="file-name">{{ $file->upf_uploaded_as }}</td>
                                <td>{{ $file->upf_size }}</td>
                                <td>{{ $file->deleted_at ? \Carbon\Carbon::parse($file->deleted_at)->format('Y-m-d H:i') : '' }}</td>
                                <td>
                                    <div class="badge bg-primary-bright text-primary">{{ $file->upf_type ?? 'File' }}</div>
                                </td>
                                <td>
                                    <div style="display:flex; flex-wrap:wrap; gap:8px;">

                                        <!-- Restore -->
                                        <form action="{{ route('file-manager.trashes.restore', $file->upf_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Restore this file?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-reply"></i> Restore
                                            </button>
                                        </form>

                                        <!-- Download -->
                                        <a href="{{ route('file-manager.download', $file->upf_file_hash) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i>
                                        </a>

                                        <!-- View -->
                                        <a href="{{ route('file-manager.view', $file->upf_file_hash) }}" class="btn btn-sm btn-info" target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No files in Trash.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $privateFiles->firstItem() }} to {{ $privateFiles->lastItem() }} of {{ $privateFiles->total() }} results
                        </div>
                        <div>
                            {{ $privateFiles->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.file-checkbox');

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
            });

            // Restore multiple
            document.getElementById('restore-selected').addEventListener('click', function() {
                const selected = Array.from(document.querySelectorAll('.file-checkbox:checked')).map(cb => cb.value);
                if(!selected.length) {
                    Swal.fire('No files selected', 'Please select files to restore', 'warning');
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to restore ${selected.length} file(s)!`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, restore',
                    cancelButtonText: 'Cancel'
                }).then(result => {
                    if(result.isConfirmed) {
                        const params = selected.map(id => `selected_files[]=${id}`).join('&');
                        const url = `{{ route('file-manager.trashes.restore-multiple') }}?` + params;
                        window.location.href = url;
                    }
                });
            });

            // Delete multiple permanently
            document.getElementById('delete-selected').addEventListener('click', function() {
                const selected = Array.from(document.querySelectorAll('.file-checkbox:checked')).map(cb => cb.value);
                if(!selected.length) {
                    Swal.fire('No files selected', 'Please select files to delete', 'warning');
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to permanently delete ${selected.length} file(s)!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete',
                    cancelButtonText: 'Cancel'
                }).then(result => {
                    if(result.isConfirmed) {
                        const form = document.getElementById('delete-multiple-form');
                        form.innerHTML = '@csrf @method("DELETE")';
                        selected.forEach(id => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'selected_files[]';
                            input.value = id;
                            form.appendChild(input);
                        });
                        form.submit();
                    }
                });
            });
        });
    </script>

    @if(session('message'))
        <script>
            Swal.fire({
                icon: '{{ session('type') ?? "success" }}',
                title: '{{ session('title') ?? "Success!" }}',
                text: '{{ session('message') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endsection
