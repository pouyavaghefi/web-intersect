@extends('services.file-manager.layouts.master')

@section('wrapper')
    <div class="content">
        <div class="content-title d-flex justify-content-between align-items-center mb-3">
            <h4>Groups</h4>
            <input type="text" id="groupSearch" class="form-control w-auto" placeholder="Search groups...">
        </div>

        <div class="row mb-4" id="groupsContainer">

            @foreach ($fileGroups as $group)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center group-item">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                            <a href="{{ route('file-manager.group.items', $group->id) }}" class="avatar avatar-lg">
                            <span class="avatar-title bg-primary rounded-pill d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                                <i class="fas fa-folder fa-lg"></i>
                            </span>
                            </a>
                        </div>
                    </div>
                    <h6 class="text-truncate mb-1 group-name">{{ $group->name }}</h6>
                    <small class="text-muted">{{ $group->files_count ?? 0 }} file{{ $group->files_count == 1 ? '' : 's' }}</small>
                </div>
            @endforeach

            <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <a href="{{ route('file-manager.groups.new') }}" class="avatar avatar-lg">
                        <span class="avatar-title rounded-pill border d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                            <i class="fas fa-plus fa-lg"></i>
                        </span>
                        </a>
                    </div>
                </div>
                <h6>Add</h6>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('groupSearch');
            const groupItems = document.querySelectorAll('.group-item');

            searchInput.addEventListener('input', function () {
                const query = searchInput.value.toLowerCase();

                groupItems.forEach(item => {
                    const name = item.querySelector('.group-name').textContent.toLowerCase();
                    if (name.includes(query)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endsection
