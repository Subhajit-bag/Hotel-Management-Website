@extends('layouts.app')

@section('title', 'User Feedbacks')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')
        
        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <section class="section">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <p class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1 d-inline-block mb-3">Admin</p>
                        <h1 class="text-9 fw-600 mb-0">User Feedbacks</h1>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-new btn-dark rounded-pill">
                        <span class="btn-text"><span>Dashboard</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>

                <div class="table-responsive bg-white border rounded-4">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Feedback</th>
                                <th style="width: 150px;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($feedbacks as $feedback)
                                <tr>
                                    <td>{{ $feedback->id }}</td>
                                    <td class="fw-600">{{ $feedback->name }}</td>
                                    <td>{{ $feedback->phone }}</td>
                                    <td>
                                        <a href="mailto:{{ $feedback->email }}">{{ $feedback->email }}</a>
                                    </td>
                                    <td style="min-width: 280px;">{{ $feedback->message }}</td>
                                    <td>{{ optional($feedback->created_at)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-body-secondary">No user feedbacks found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $feedbacks->links() }}
                </div>
            </section>
        </div>
    </div>
</div>
@endsection