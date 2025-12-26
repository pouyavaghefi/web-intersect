@extends('services.file-manager.layouts.master')

@section('wrapper')
    <!-- Content -->
    <div class="content">
        <div class="card bg-primary-bright border-0">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-2 col-md-3">
                        <figure>
                            <img class="img-fluid" src="/file-manager/assets/media/svg/upgrade.svg" alt="upgrade">
                        </figure>
                    </div>
                    <div class="col-xl-10 col-md-9">
                        <div class="d-md-flex align-items-center justify-content-between text-center text-md-left p-4 p-md-0">
                            <div class="mr-3">
                                <h4 class="mb-3">Get an Upgrade</h4>
                                <p class="text-muted">Get additional 500 GB space for your documents and files. Expand
                                    your storage and enjoy your business. Change plan for more space.</p>
                                <a href="#" class="small">Close</a>
                            </div>
                            <div class="flex-shrink-0 ml-3">
                                <button class="btn btn-outline-primary btn-lg2">Upgrade Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <h4>Daily Usage</h4>
                <div id="daily-usage"></div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="row mb-4">
                            <div class="col-md-8 offset-md-2">
                                <img src="/file-manager/assets/media/svg/report.svg" class="img-fluid" alt="report">
                            </div>
                        </div>
                        <h4 class="my-3">Create Report</h4>
                        <p class="text-muted">Create reports to grow their business and serve their customers better. Use this tool to generate reports.</p>
                        <button class="btn btn-outline-primary btn-lg2">Start Now</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-title d-flex justify-content-between">
            <h4>Favorite Folders</h4>
            <a href="files.html">View All</a>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-4">
                            <div>
                                <i class="font-size-22 ti-folder"></i>
                            </div>
                            <div>
                                <div class="avatar-group">
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Baxie Roseblade">
                                        <img src="/file-manager/assets/media/image/user/man_avatar5.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Mella Mixter">
                                        <img src="/file-manager/assets/media/image/user/women_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Jo Hugill">
                                        <img src="/file-manager/assets/media/image/user/man_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Cullie Philcott">
                                        <span class="avatar-title bg-primary rounded-circle">+ 5</span>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5>Facebook Videos</h5>
                            <div class="dropdown">
                                <a href="#" class="btn btn-floating" data-toggle="dropdown">
                                    <i class="ti-more-alt"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="#" class="dropdown-item" data-sidebar-target="#view-detail">View Details</a>
                                    <a href="#" class="dropdown-item">Share</a>
                                    <a href="#" class="dropdown-item">Download</a>
                                    <a href="#" class="dropdown-item">Copy to</a>
                                    <a href="#" class="dropdown-item">Move to</a>
                                    <a href="#" class="dropdown-item">Rename</a>
                                    <a href="#" class="dropdown-item">Delete</a>
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">1.754 Files</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-4">
                            <div>
                                <i class="font-size-22 ti-folder"></i>
                            </div>
                            <div>
                                <div class="avatar-group">
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Baxie Roseblade">
                                        <img src="/file-manager/assets/media/image/user/man_avatar5.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Mella Mixter">
                                        <img src="/file-manager/assets/media/image/user/women_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Jo Hugill">
                                        <img src="/file-manager/assets/media/image/user/man_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Cullie Philcott">
                                        <span class="avatar-title bg-primary rounded-circle">+ 5</span>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5>YouTube Videos</h5>
                            <div class="dropdown">
                                <a href="#" class="btn btn-floating" data-toggle="dropdown">
                                    <i class="ti-more-alt"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="#" class="dropdown-item" data-sidebar-target="#view-detail">View Details</a>
                                    <a href="#" class="dropdown-item">Share</a>
                                    <a href="#" class="dropdown-item">Download</a>
                                    <a href="#" class="dropdown-item">Copy to</a>
                                    <a href="#" class="dropdown-item">Move to</a>
                                    <a href="#" class="dropdown-item">Rename</a>
                                    <a href="#" class="dropdown-item">Delete</a>
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">3.512 Files</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-4">
                            <div>
                                <i class="font-size-22 ti-folder"></i>
                            </div>
                            <div>
                                <div class="avatar-group">
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Baxie Roseblade">
                                        <img src="/file-manager/assets/media/image/user/man_avatar5.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Mella Mixter">
                                        <img src="/file-manager/assets/media/image/user/women_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Jo Hugill">
                                        <img src="/file-manager/assets/media/image/user/man_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Cullie Philcott">
                                        <span class="avatar-title bg-primary rounded-circle">+ 5</span>
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5>Instagram Videos</h5>
                            <div class="dropdown">
                                <a href="#" class="btn btn-floating" data-toggle="dropdown">
                                    <i class="ti-more-alt"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="#" class="dropdown-item" data-sidebar-target="#view-detail">View Details</a>
                                    <a href="#" class="dropdown-item">Share</a>
                                    <a href="#" class="dropdown-item">Download</a>
                                    <a href="#" class="dropdown-item">Copy to</a>
                                    <a href="#" class="dropdown-item">Move to</a>
                                    <a href="#" class="dropdown-item">Rename</a>
                                    <a href="#" class="dropdown-item">Delete</a>
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">1.908 Files</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-4">
                            <div>
                                <i class="font-size-22 ti-folder"></i>
                            </div>
                            <div>
                                <div class="avatar-group">
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Baxie Roseblade">
                                        <img src="/file-manager/assets/media/image/user/man_avatar5.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                    <figure class="avatar avatar-sm" data-toggle="tooltip" title="Mella Mixter">
                                        <img src="/file-manager/assets/media/image/user/women_avatar1.jpg" class="rounded-circle"
                                             alt="image">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5>My Downloads</h5>
                            <div class="dropdown">
                                <a href="#" class="btn btn-floating" data-toggle="dropdown">
                                    <i class="ti-more-alt"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="#" class="dropdown-item" data-sidebar-target="#view-detail">View Details</a>
                                    <a href="#" class="dropdown-item">Share</a>
                                    <a href="#" class="dropdown-item">Download</a>
                                    <a href="#" class="dropdown-item">Copy to</a>
                                    <a href="#" class="dropdown-item">Move to</a>
                                    <a href="#" class="dropdown-item">Rename</a>
                                    <a href="#" class="dropdown-item">Delete</a>
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">218 Files</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-title d-flex justify-content-between">
            <h4>Quick Access</h4>
            <a href="#">View All</a>
        </div>

        <div class="row mb-4">
            <div class="col-md-2 text-center">
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="#" class="avatar avatar-lg">
                    <span class="avatar-title bg-primary rounded-pill">
                        <i class="fas fa-image"></i>
                    </span>
                        </a>
                    </div>
                </div>
                <h6>Images</h6>
            </div>
            <div class="col-md-2 text-center">
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="#" class="avatar avatar-lg">
                    <span class="avatar-title bg-secondary rounded-pill">
                        <i class="fas fa-video"></i>
                    </span>
                        </a>
                    </div>
                </div>
                <h6>Videos</h6>
            </div>
            <div class="col-md-2 text-center">
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="#" class="avatar avatar-lg">
                    <span class="avatar-title bg-success rounded-pill">
                        <i class="fas fa-music"></i>
                    </span>
                        </a>
                    </div>
                </div>
                <h6>Music</h6>
            </div>
            <div class="col-md-2 text-center">
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="#" class="avatar avatar-lg">
                    <span class="avatar-title bg-warning rounded-pill">
                        <i class="fas fa-file-alt"></i>
                    </span>
                        </a>
                    </div>
                </div>
                <h6>Documents</h6>
            </div>
            <div class="col-md-2 text-center">
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="#" class="avatar avatar-lg">
                    <span class="avatar-title bg-info rounded-pill">
                        <i class="fas fa-download"></i>
                    </span>
                        </a>
                    </div>
                </div>
                <h6>Downloads</h6>
            </div>
            <div class="col-md-2 text-center">
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="#" class="avatar avatar-lg">
                    <span class="avatar-title rounded-pill">
                        <i class="fas fa-plus"></i>
                    </span>
                        </a>
                    </div>
                </div>
                <h6>Add</h6>
            </div>
        </div>
    </div>
    <!-- ./ Content -->
@endsection
