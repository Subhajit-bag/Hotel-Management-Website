@extends('layouts.app')

@section('title', 'Blog - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Latest news, events, and stories from The Mist Luxury Hotel.')

@section('content')
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">Blog</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Blog</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog/News -->
    <div class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row gy-5 gx-4">
                        @forelse($blogs as $blog)
                        @php
                            $category = collect($blog->tags)->filter()->first() ?: 'News';
                            $dateLabel = $blog->published_date?->format('d M Y') ?? $blog->created_at->format('d M Y');
                            $excerpt = \Illuminate\Support\Str::limit(strip_tags($blog->description), 220);
                        @endphp
                        <div class="col-12">
                            <div class="blog-post card h-100 rounded-5 shadow-none border-0">
                                <a class="d-flex rounded-5 overflow-hidden" href="{{ route('blog.show', $blog) }}">
                                    <img class="card-img-top rounded-5" src="{{ $blog->image_url }}" alt="{{ $blog->title }}">
                                    <div class="position-absolute top-0 start-0 text-3 fw-600 bg-primary text-light rounded-pill px-3 py-1 mt-4 ms-4">{{ $category }}</div>
                                </a>
                                <div class="card-body p-4 m-2">
                                    <ul class="meta-blog text-3 mb-2">
                                        <li><i class="fa-solid fa-calendar-alt"></i> {{ $dateLabel }}</li>
                                        <li><a href="#"><i class="fa-solid fa-user"></i> Admin</a></li>
                                    </ul>
                                    <h3 class="title-blog text-7 lh-sm mb-2"><a class="text-7" href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a></h3>
                                    <p class="text-3 text-body-secondary">{{ $excerpt }}</p>
                                    <a href="{{ route('blog.show', $blog) }}" class="btn btn-new btn-primary rounded-pill">
                                        <span class="btn-text"><span>Read more</span></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <p class="text-3 text-body-secondary text-center py-5 mb-0">No blog posts are published yet. Check back soon.</p>
                        </div>
                        @endforelse
                    </div>

                    @if($blogs->hasPages())
                    <div class="mt-5 pt-4 d-flex justify-content-center">
                        {{ $blogs->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                </div>
                <div class="col-lg-4">
                    <!-- Search -->
                    <div class="input-group mb-4">
                        <input class="form-control rounded-start-pill shadow-none text-4 border-0 py-2 ps-4 pe-0" type="search" id="search-input-blog" placeholder="Search" value="">
                        <span class="input-group-text bg-transparent rounded-end-pill border-0 p-0">
                            <button class="btn text-body-tertiary bg-white shadow-none rounded-end-pill text-3 py-2 px-3 h-100" type="button"><i class="fa-solid fa-search"></i></button>
                        </span>
                    </div>

                    <!-- Recent Posts -->
                    <div class="bg-white rounded-5 p-4 mb-4">
                        <h4 class="text-6 fw-600 mb-4">Recent Posts</h4>
                        <div class="side-post">
                            @forelse($recentBlogs as $recentBlog)
                            @php
                                $recentDate = $recentBlog->published_date?->format('d M Y') ?? $recentBlog->created_at->format('d M Y');
                            @endphp
                            <div class="item-post">
                                <div class="img-thumb"><a href="{{ route('blog.show', $recentBlog) }}"><img class="img-fluid rounded-3" src="{{ $recentBlog->image_url }}" alt=""></a></div>
                                <div class="caption">
                                    <a href="{{ route('blog.show', $recentBlog) }}">{{ $recentBlog->title }}</a>
                                    <p class="date-post">{{ $recentDate }}</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-3 text-body-secondary mb-0">No posts yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Popular Tags -->
                    <div class="bg-white rounded-5 p-4 mb-4">
                        <h4 class="text-6 fw-600 mb-4">Popular Tags</h4>
                        <div class="tags text-2 fw-500">
                            @forelse($popularTags as $tag)
                            <a href="{{ route('blog') }}">{{ $tag }}</a>
                            @empty
                            <span class="text-body-secondary">—</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
