@extends('admin.main')
@section('main_container')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div>
            <a href="{{ route('admin.blogs.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> New Blog Post
            </a>
            <a href="{{ route('admin.PortfolioItem.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm ml-2">
                <i class="fas fa-plus fa-sm text-white-50"></i> Add Portfolio
            </a>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row">
        <!-- Service Count Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Services</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $servicesCount }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-briefcase fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Portfolio Count Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Portfolio</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $portfolioCount }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-images fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Blog Posts Count Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Blog Posts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $blogCount }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-blog fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Subscribers Count Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Subscribers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $subscriberCount }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-envelope-open-text fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registered Users Count Card (New KPI) -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Registered Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $userCount }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section (Commented Out) -->
    {{-- <div class="row">...</div> --}}

    <!-- Quick Actions + Recent -->
    <div class="row">
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6></div>
                <div class="card-body">
                    <a href="{{ route('admin.servies.create') }}" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-plus mr-2"></i>Add Service
                    </a>
                    <a href="{{ route('admin.PortfolioItem.create') }}" class="btn btn-success btn-block mb-2">
                        <i class="fas fa-plus mr-2"></i>Add Portfolio
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-info btn-block mb-2">
                        <i class="fas fa-plus mr-2"></i>New Blog Post
                    </a>
                    <a href="{{ route('admin.Newsletter.index') }}" class="btn btn-warning btn-block">
                        <i class="fas fa-paper-plane mr-2"></i>Send Newsletter
                    </a>
                </div>
            </div>

            <!-- Checklist -->
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Section Checklist</h6></div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Services <span class="badge badge-success badge-pill">{{ $servicesCount }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Portfolio <span class="badge badge-success badge-pill">{{ $portfolioCount }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pricing <span class="badge badge-info badge-pill">{{ $pricingCount }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Team <span class="badge badge-success badge-pill">{{ $teamCount }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            FAQ <span class="badge badge-warning badge-pill">{{ $faqsCount }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Blog <span class="badge badge-info badge-pill">{{ $blogCount }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Newsletter <span class="badge badge-success badge-pill">{{ $subscriberCount }} Subs</span>
                        </li>
                        <!-- User Count in Checklist -->
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Users <span class="badge badge-danger badge-pill">{{ $userCount }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Recent Updates (Content) + Recent Users Table -->
        <div class="col-lg-8">
            
            <!-- Recent Updates (Blog/Portfolio) -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Updates (Content)</h6>
                    <a href="/admin/blog" class="small">View all</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBlogs as $blog)
                                    <tr>
                                        <td><span class="badge badge-info">Blog</span></td>
                                        <td>{{ $blog->title }}</td>
                                        <td><span class="badge badge-success">{{ $blog->status }}</span></td>
                                        <td>{{ $blog->updated_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                                @foreach($recentPortfolios as $portfolio)
                                    <tr>
                                        <td><span class="badge badge-success">Portfolio</span></td>
                                        <td>{{ $portfolio->title }}</td>
                                        <td><span class="badge badge-warning">Draft</span></td>
                                        <td>{{ $portfolio->updated_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Recent Registered Users Table (New Table) -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-danger">Recent Registered Users (Non-Admin)</h6>
                    {{-- Future: <a href="{{ route('admin.users.index') }}" class="small">View all users</a> --}}
                </div>
                <div class="card-body">
                    @if($recentUsers->isEmpty())
                        <p class="text-center text-gray-500">Abhi koi naye user register nahi huye hain.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentUsers as $user)
                                        <tr>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->created_at->diffForHumans() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </div>

</div>

<!-- Charts JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Charts remain static for now
</script>
@endsection
