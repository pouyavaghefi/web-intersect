@extends('services.file-manager.layouts.master')

@section('wrapper')
    <div class="content">
        <div class="container py-4">

            <div class="content-title d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Group Items of {{ $group->name }}</h4>
            </div>

            <div class="mb-4">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover mb-0">
                        <thead>
                        <tr>
                            <th>Menu Item</th>
                            <th>Name</th>
                            <th>Size</th>
                            <th>Modified</th>
                            <th>Label</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $menuCounter = 0; @endphp
                        @forelse($privateFiles as $file)
                            <tr>
                                <td>{{ ++$menuCounter }}<small> / ID: {{ $file->upf_id }}</small></td>
                                <td>{{ $file->upf_uploaded_as }}</td>
                                <td>
                                    @if($file->upf_size >= 1048576)
                                        {{ number_format($file->upf_size / 1048576, 2) }} MB
                                    @elseif($file->upf_size >= 1024)
                                        {{ number_format($file->upf_size / 1024, 2) }} KB
                                    @else
                                        {{ $file->upf_size }} B
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($file->updated_at)->format('Y-m-d H:i') }}</td>
                                <td>
                                    <span class="badge bg-primary-bright text-primary">{{ $file->upf_type ?? 'File' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ url('file-manager/view/' . $file->upf_file_hash) }}"
                                           class="btn btn-sm btn-outline-primary" target="_blank">View</a>

                                        <form action="{{ route('file-manager.group.remove', ['file_id' => $file->upf_id, 'group_id' => $group->id]) }}"
                                              method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to remove this file from the group?')">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No files in this group.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Drag and Drop Upload -->
            <div class="mb-4">
                <form action="{{ route('file-manager.group.upload', $group->id) }}" method="POST" enctype="multipart/form-data" class="dropzone" id="groupUploadDropzone">
                    @csrf
                    <div class="dz-message text-center p-4" style="border: 2px dashed #007bff; border-radius: 8px; cursor: pointer;">
                        <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                        <p>Drag & drop files here or click to upload</p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Dropzone JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script>
        Dropzone.autoDiscover = false;

        const groupDropzone = new Dropzone("#groupUploadDropzone", {
            paramName: "file",
            maxFilesize: 50, // MB
            acceptedFiles: "image/*,application/pdf,video/*,text/*,.doc,.docx,.xls,.xlsx,.ppt,.pptx",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function(file, response) {
                // Reload the page after successful upload
                setTimeout(() => location.reload(), 1000);
            },
            error: function(file, response) {
                let message = '';

                // Laravel returns JSON with errors
                if (response && response.responseJSON && response.responseJSON.message) {
                    message = response.responseJSON.message;
                } else if (typeof response === 'string') {
                    message = response;
                } else if (response && response.message) {
                    message = response.message;
                } else {
                    message = 'Upload failed.';
                }

                console.error(response);
                Swal.fire('Upload Error', message, 'error');
            }
        });

    </script>
@endsection
