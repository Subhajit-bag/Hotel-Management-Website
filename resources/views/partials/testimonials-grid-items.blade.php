@foreach($testimonials as $testimonial)
<div class="col-md-6 wow fadeInUp" data-wow-delay=".1s">
    <div class="bg-white rounded-5 p-5 h-100">
        <div class="mb-4">
            <i class="fa-solid fa-quote-left text-primary text-8 opacity-25"></i>
        </div>
        <p class="lh-lg mb-4">"{{ $testimonial->description }}"</p>
        <div class="d-flex align-items-center gap-3">
            @if(!empty($testimonial->image_path) && file_exists(base_path($testimonial->image_path)))
            <img class="rounded-circle" src="{{ asset($testimonial->image_path) }}" alt="{{ $testimonial->user_name }}" style="width: 60px; height: 60px; object-fit: cover;">
            @else
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-user fa-2x"></i>
            </div>
            @endif
            <div>
                <h3 class="text-4 fw-600 mb-1">{{ $testimonial->user_name }}</h3>
                @if(!empty($testimonial->from_location))
                <div class="text-3 fw-500 text-body-tertiary">From {{ $testimonial->from_location }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach