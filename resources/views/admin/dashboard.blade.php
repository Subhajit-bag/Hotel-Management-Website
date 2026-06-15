@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <span id="adminName">Admin User</span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" id="logoutDropdown"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Total Bookings</h6>
                                    <h2 class="mb-0">156</h2>
                                </div>
                                <i class="fas fa-calendar-check fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Active Users</h6>
                                    <h2 class="mb-0">1,284</h2>
                                </div>
                                <i class="fas fa-users fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Available Rooms</h6>
                                    <h2 class="mb-0">42</h2>
                                </div>
                                <i class="fas fa-bed fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">Revenue</h6>
                                    <h2 class="mb-0">$12,450</h2>
                                </div>
                                <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="alert alert-success">
                <h4 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Welcome Back!</h4>
                <p>You have successfully logged in as administrator. This is the demo dashboard showing frontend-only authentication.</p>
                <hr>
                <p class="mb-0">Any email and password combination works for this demo. To logout, click the logout button.</p>
            </div>

            <!-- Recent Bookings Table -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-2"></i>Recent Bookings
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Room</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1001</td>
                                    <td>John Doe</td>
                                    <td>Deluxe Suite</td>
                                    <td>2024-01-15</td>
                                    <td>2024-01-20</td>
                                    <td><span class="badge bg-success">Confirmed</span></td>
                                </tr>
                                <tr>
                                    <td>#1002</td>
                                    <td>Jane Smith</td>
                                    <td>Executive Room</td>
                                    <td>2024-01-16</td>
                                    <td>2024-01-18</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>#1003</td>
                                    <td>Mike Johnson</td>
                                    <td>Standard Room</td>
                                    <td>2024-01-17</td>
                                    <td>2024-01-22</td>
                                    <td><span class="badge bg-success">Confirmed</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

@push('styles')
<style>
    .card {
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .opacity-50 {
        opacity: 0.5;
    }
</style>
@endpush

@push('scripts')
<script>
    // Display logged in email
    function displayAdminInfo() {
        const adminEmail = localStorage.getItem('adminEmail') || sessionStorage.getItem('adminEmail') || 'Admin User';
        const adminNameSpan = document.getElementById('adminName');
        if (adminNameSpan) {
            // Show email or first part of email as name
            const displayName = adminEmail.includes('@') ? adminEmail.split('@')[0] : adminEmail;
            adminNameSpan.textContent = displayName;
        }
    }
    
    // Check authentication status
    function checkAuth() {
        const isLoggedIn = localStorage.getItem('adminLoggedIn') === 'true' || sessionStorage.getItem('adminLoggedIn') === 'true';
        // If not logged in, don't hard-redirect from every admin view.
        // (This dashboard-only view previously caused redirect loops when navigating.)
        if (!isLoggedIn) {
            return false;
        }
        return true;
    }

    
    // Logout function
    function logout() {
        localStorage.removeItem('adminEmail');
        localStorage.removeItem('adminLoggedIn');
        sessionStorage.removeItem('adminEmail');
        sessionStorage.removeItem('adminLoggedIn');
        window.location.href = "{{ url('/admin/login') }}";
    }
    
    // Event listeners for logout buttons
    document.getElementById('logoutBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        logout();
    });
    
    document.getElementById('logoutDropdown')?.addEventListener('click', function(e) {
        e.preventDefault();
        logout();
    });
    
    // Check auth and display info on page load
    checkAuth();
    displayAdminInfo();
</script>
@endpush
@endsection
