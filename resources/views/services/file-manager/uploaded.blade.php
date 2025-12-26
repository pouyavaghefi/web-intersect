@extends('services.file-manager.layouts.master')

@section('wrapper')
    <div class="content">
        <div class="container py-4">

            <div class="content-title d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Recent Uploads</h4>
            </div>

            <!-- Delete Selected Button -->
            @if(count($privateFiles) != 0)
                <div class="mb-3">
                    <button id="delete-selected" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Selected
                    </button>
                    <a href="/file-manager/advanced-search" class="btn btn-primary text-white">
                        <i class="fas fa-search"></i> Advanced Search
                    </a>
                </div>
            @endif

            <div class="mb-4">
                @if(count($privateFiles) != 0)
                <div class="mb-3">
                    <input type="text" id="fileSearchInput" class="form-control" placeholder="Search files by name...">
                </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-borderless table-hover mb-0">
                        <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Menu Item</th>
                            <th>Name</th>
                            <th>Size</th>
                            <th>Modified</th>
                            <th>Label</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php($menuCounter = 0)
                        @forelse($privateFiles as $file)
                            <tr data-file-id="{{ $file->upf_id }}">
                                <td><input type="checkbox" name="selected_files[]" value="{{ $file->upf_id }}" class="file-checkbox"></td>
                                <td>{{ ++$menuCounter }}<small> / ID: {{ $file->upf_id }}</small></td>
                                <td class="file-name">{{ $file->upf_uploaded_as }}</td>
                                <td>{{ $file->upf_size }}</td>
                                <td>{{ $file->updated_at ? \Carbon\Carbon::parse($file->updated_at)->format('Y-m-d H:i') : '' }}</td>
                                <td><span class="badge bg-primary-bright text-primary">{{ $file->upf_type ?? 'File' }}</span></td>
                                <td>{{ $file->updated_at ?? '' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('file-manager.download', $file->upf_file_hash) }}" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></a>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="editFileName('{{ $file->upf_id }}', '{{ $file->upf_uploaded_as }}')"><i class="fas fa-edit"></i></button>
                                        <a href="{{ route('file-manager.view', $file->upf_file_hash) }}" class="btn btn-sm btn-info text-white" target="_blank"><i class="fas fa-eye"></i></a>
                                        <button class="btn btn-sm btn-success" onclick="openGroupModal({{ $file->upf_id }})"><i class="fas fa-folder-plus"></i> Group</button>
                                        @if($file->share_token)
                                            <button class="btn btn-sm btn-dark"
                                                    onclick="showShareUrl('{{ route('file-manager.share.view', $file->share_token) }}')">
                                                <i class="fas fa-link"></i> URL
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-secondary"
                                                    onclick="shareFile('{{ $file->upf_id }}')">
                                                <i class="fas fa-share"></i> Share
                                            </button>
                                        @endif


                                        <form action="{{ route('file-manager.trash', $file->upf_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Move this file to trash?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-trash-alt"></i> Trash</button>
                                        </form>
                                        <form action="{{ route('file-manager.delete', $file->upf_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete permanently?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    </div>

                                    <!-- Group Modal -->
                                    <div class="modal fade" id="groupModal-{{ $file->upf_id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Assign to Group</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <!-- Inside the group modal body -->
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" placeholder="Search groups..." id="groupSearchInput-{{ $file->upf_id }}">
                                                </div>
                                                <div id="group-list-{{ $file->upf_id }}">
                                                    <div class="text-center">Loading groups...</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Group Modal -->

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No files uploaded yet.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>Showing {{ $privateFiles->firstItem() }} to {{ $privateFiles->lastItem() }} of {{ $privateFiles->total() }} results</div>
                        <div>{{ $privateFiles->links('pagination::bootstrap-5') }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Edit file name
            document.querySelectorAll('.btn-warning').forEach(button => {
                button.addEventListener('click', e => {
                    e.preventDefault();
                    const tr = button.closest('tr');
                    const fileId = tr.dataset.fileId;
                    const currentName = tr.querySelector('.file-name').textContent;

                    Swal.fire({
                        title: 'Edit File Name',
                        input: 'text',
                        inputLabel: 'New file name',
                        inputValue: currentName,
                        showCancelButton: true,
                        confirmButtonText: 'Save',
                        preConfirm: (newName) => {
                            if (!newName) Swal.showValidationMessage('File name cannot be empty');
                            return newName;
                        }
                    }).then(result => {
                        if (result.isConfirmed) {
                            fetch(`/file-manager/${fileId}/rename`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({upf_uploaded_as: result.value})
                            })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        Swal.fire('Saved!', data.message, 'success');
                                        tr.querySelector('.file-name').textContent = result.value;
                                    } else Swal.fire('Error', data.message, 'error');
                                })
                                .catch(() => Swal.fire('Error', 'Something went wrong', 'error'));
                        }
                    });
                });
            });

            // Select/Deselect All
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.file-checkbox');
            selectAll.addEventListener('change', () => {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
            });

            // Delete Selected
            const deleteBtn = document.getElementById('delete-selected');
            deleteBtn.addEventListener('click', () => {
                const selected = Array.from(document.querySelectorAll('.file-checkbox:checked')).map(cb => cb.value);
                if (selected.length === 0) {
                    Swal.fire('No files selected', 'Please select files to delete', 'warning');
                    return;
                }
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to move ${selected.length} file(s) to trash!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, move to trash',
                    cancelButtonText: 'Cancel'
                }).then(result => {
                    if (result.isConfirmed) {
                        const params = selected.map(id => `selected_files[]=${id}`).join('&');
                        const url = @json(route('file-manager.delete-multiple')) +'?' + params;
                        window.location.href = url;
                    }
                });
            });
        });

        // Open group modal and fetch groups
        function openGroupModal(fileId) {
            const modalEl = document.getElementById(`groupModal-${fileId}`);
            const listContainer = document.getElementById(`group-list-${fileId}`);
            const searchInput = document.getElementById(`groupSearchInput-${fileId}`);
            const modal = new bootstrap.Modal(modalEl);
            modal.show();

            function loadGroups(query = '') {
                listContainer.innerHTML = '<div class="text-center">Loading groups...</div>';
                axios.get('{{ route("file-manager.groups.index") }}', {params: {file_id: fileId, search: query}})
                    .then(res => {
                        const groups = res.data;
                        if (!groups.length) {
                            listContainer.innerHTML = '<p class="text-muted">No groups found.</p>';
                            return;
                        }

                        listContainer.innerHTML = groups.map(g => `
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="${g.id}" id="group-${fileId}-${g.id}" ${g.assigned ? 'checked' : ''}>
                        <label class="form-check-label" for="group-${fileId}-${g.id}">
                            ${g.name} (${g.file_count})
                        </label>
                    </div>
                `).join('');

                        // Add Save button
                        if (!document.getElementById(`group-save-${fileId}`)) {
                            const saveBtn = document.createElement('button');
                            saveBtn.className = 'btn btn-success mt-3';
                            saveBtn.id = `group-save-${fileId}`;
                            saveBtn.textContent = 'Save';
                            saveBtn.onclick = () => saveGroups(fileId);
                            listContainer.appendChild(saveBtn);
                        }
                    })
                    .catch(() => {
                        listContainer.innerHTML = '<p class="text-danger">Failed to load groups.</p>';
                    });
            }

            // Initial load
            loadGroups();

            // Live search
            searchInput.addEventListener('input', () => loadGroups(searchInput.value));
        }


        // Save selected groups
        function saveGroups(fileId) {
            const checkboxes = document.querySelectorAll(`#group-list-${fileId} input[type="checkbox"]`);
            const selectedGroups = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);

            axios.post(`/file-manager/${fileId}/assign-group`, {
                group_ids: selectedGroups
            }, {
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
            })
                .then(res => {
                    Swal.fire('Success', 'Groups updated!', 'success');
                    var modalEl = document.getElementById(`groupModal-${fileId}`);
                    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.hide();
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Success', 'Group Changes Updated!', 'success');
                });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('fileSearchInput');
            const tableRows = document.querySelectorAll('table tbody tr');

            searchInput.addEventListener('input', () => {
                const query = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const fileName = row.querySelector('.file-name').textContent.toLowerCase();
                    if (fileName.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>
    <script>
        function shareFile(fileId) {
            axios.post(`/file-manager/${fileId}/share`, {}, {
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
                .then(res => {
                    if (res.data.success) {
                        const link = res.data.url;

                        Swal.fire({
                            title: 'Public Link',
                            html: `
                    <input id="share-link" type="text" class="form-control mb-2" value="${link}" readonly>
                    <button id="copy-link" class="btn btn-primary w-100">Copy to Clipboard</button>
                `,
                            showConfirmButton: false,
                            didOpen: () => {
                                document.getElementById('copy-link').addEventListener('click', () => {
                                    navigator.clipboard.writeText(link).then(() => {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Copied!',
                                            text: 'Link copied to clipboard',
                                            timer: 1500,
                                            showConfirmButton: false
                                        });
                                    });
                                });
                            }
                        });
                    }
                })
                .catch(() => Swal.fire('Error', 'Failed to generate link', 'error'));
        }
    </script>
    <script>
        function showShareUrl(link) {
            Swal.fire({
                title: 'Public Link',
                html: `
            <input id="share-link" class="form-control mb-2" value="${link}" readonly>
            <button id="copy-link" class="btn btn-primary w-100">Copy to Clipboard</button>
        `,
                showConfirmButton: false,
                didOpen: () => {
                    document.getElementById('copy-link').onclick = () => {
                        navigator.clipboard.writeText(link).then(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Copied!',
                                timer: 1200,
                                showConfirmButton: false
                            });
                        });
                    };
                }
            });
        }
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
