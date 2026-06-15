@extends('layouts.app')

@section('title', $blog->title.' - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($blog->description), 160))

@section('content')
@php
    $dateLabel = $blog->published_date?->format('d M Y') ?? $blog->created_at->format('d M Y');
@endphp
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">{{ $blog->title }}</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('blog') }}">Blog</a></li>
                        <li class="active">{{ \Illuminate\Support\Str::limit($blog->title, 42) }}</li>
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
                    <div class="blog-post">
                        <ul class="meta-blog text-3 mb-4">
                            <li><i class="fa-solid fa-calendar-days"></i> {{ $dateLabel }}</li>
                            <li><a href="#"><i class="fa-solid fa-user"></i> Admin</a></li>
                        </ul>
                        <p class="mb-4">
                            <a href="{{ $blog->image_url }}" target="_blank" rel="noopener noreferrer">
                                <img class="img-fluid rounded-5 w-100" style="max-height: 450px; object-fit: cover;" src="{{ $blog->image_url }}" alt="{{ $blog->title }}">
                            </a>
                        </p>
                        <div class="card-body px-0 pb-0">
                            <div class="text-3 text-body-secondary lh-lg">
                                @if($blogDetail)
                                    @if($blogDetail->description)
                                        <p>{!! nl2br(e($blogDetail->description)) !!}</p>
                                    @endif
                                    @if($blogDetail->description2)
                                        <p>{!! nl2br(e($blogDetail->description2)) !!}</p>
                                    @endif
                                    
                                    @if($blogDetail->dialog)
                                        <blockquote class="blockquote">
                                            <p class="mb-0">{!! nl2br(e($blogDetail->dialog)) !!}</p> <br/>
                                            @if($blogDetail->speaker)
                                                <footer class="blockquote-footer">{{ $blogDetail->speaker }}</footer>
                                            @endif
                                        </blockquote>
                                    @endif
                                    @if($blogDetail->description3)
                                        <p>{!! nl2br(e($blogDetail->description3)) !!}</p>
                                    @endif
                                    @if($blogDetail->title)
                                        <h3 class="text-6 fw-600 mb-3">{{ $blogDetail->title }}</h3>
                                    @endif
                                    @if($blogDetail->description4)
                                        <p>{!! nl2br(e($blogDetail->description4)) !!}</p>
                                    @endif
                                    
                                    @if($blogDetail->pic1)
                                        <div class="mb-4">
                                            <img class="img-fluid rounded-5 w-100" style="max-height: 380px; object-fit: cover;" src="{{ route('uploads.blog-cards-details.show', ['filename' => basename($blogDetail->pic1)]) }}" alt="Blog Detail Image 1">
                                        </div>
                                    @endif
                                    @if($blogDetail->pic2)
                                        <div class="mb-4">
                                            <img class="img-fluid rounded-5 w-100" style="max-height: 380px; object-fit: cover;" src="{{ route('uploads.blog-cards-details.show', ['filename' => basename($blogDetail->pic2)]) }}" alt="Blog Detail Image 2">
                                        </div>
                                    @endif
                                    @if($blogDetail->description5)
                                        <p>{!! nl2br(e($blogDetail->description5)) !!}</p>
                                    @endif
                                    @if($blogDetail->description6)
                                        <p>{!! nl2br(e($blogDetail->description6)) !!}</p>
                                    @endif
                                @else
                                    {!! nl2br(e($blog->description)) !!}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Search -->
                    <div class="input-group mb-4">
                        <input class="form-control rounded-start-pill shadow-none text-4 border-0 py-2 ps-4 pe-0" type="search" placeholder="Search" value="">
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
                            <p class="text-3 text-body-secondary mb-0">No other posts yet.</p>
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
