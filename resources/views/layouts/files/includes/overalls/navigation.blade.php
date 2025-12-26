@php
    $uri = request()->path();
    $fileGroupsCount = DB::table('file_groups')->count();
    $userPrivateFilesCount = DB::table('user_private_files')->count();
@endphp

<div class="navigation">
    <div class="logo">
        <a href="{{ env('APP_URL') }}/file-manager/upload">
            <img src="{{ asset('file-manager/assets/media/image/logo.png') }}" alt="logo">
        </a>
    </div>
    <ul>
        <li>
            <a href="/file-manager/home" @if($uri == "file-manager/home") class="active" @endif>
                <i class="nav-link-icon fa-solid fa-chart-pie"></i>
                <span class="nav-link-label">Home</span>
                <span class="badge badge-danger badge-small">2</span>
            </a>
        </li>

        <li>
            <a href="/file-manager/uploaded" @if($uri == "file-manager/uploaded") class="active" @endif>
                <i class="nav-link-icon fa-solid fa-file"></i>
                <span class="nav-link-label">Uploaded</span>
                <span class="badge badge-warning">{{ $userPrivateFilesCount != 0 ? $userPrivateFilesCount : '' }}</span>
            </a>
        </li>
        <li>
            <a href="/file-manager/groups" @if($uri == "file-manager/groups") class="active" @endif>
                <i class="nav-link-icon fa-solid fa-layer-group"></i>
                <span class="nav-link-label">Groups</span>
                <span class="badge badge-info">{{ $fileGroupsCount != 0 ? $fileGroupsCount : '' }}</span>
            </a>
        </li>
        <li>
            <a href="/file-manager/activities">
                <i class="nav-link-icon fa-solid fa-chart-line"></i>
                <span class="nav-link-label">Activities</span>
            </a>
        </li>
{{--        <li>--}}
{{--            <a href="users.html">--}}
{{--                <i class="nav-link-icon fa-solid fa-user"></i>--}}
{{--                <span class="nav-link-label">Users</span>--}}
{{--            </a>--}}
{{--        </li>--}}
        <li>
            <a href="{{ route('logout') }}" style="
        color:#fff;
        display:flex;
        align-items:center;
        gap:8px;
        width:100%;
        padding:10px 15px;
    ">
                <i class="fa-solid fa-right-from-bracket" style="color:#fff;"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>
