@php
    $testimonials = $testimonials ?? collect();
    $sectionClass = $sectionClass ?? 'section';
    $label = $label ?? 'Our Testimonials';
    $title = $title ?? null;
    $linkUrl = $linkUrl ?? null;
    $linkText = $linkText ?? 'More Reviews';
    $testimonialPairs = $testimonials->values()->chunk(2);
@endphp

<section class="{{ $sectionClass }}">
    <div class="container">
        <div class="mx-auto text-center mb-5">
            <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $label }}</span></p>
            @if($title)
            <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">{!! $title !!}</h2>
            @endif
        </div>

        @if($testimonials->count() > 0)
        <div class="swiper testimonial-swiper wow fadeInUp" data-loop="true" data-autoplay="true" data-delay="3000" data-speed="600" data-margin="30" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1">
            <div class="swiper-wrapper">
                @foreach($testimonialPairs as $pair)
                <div class="swiper-slide">
                    <div class="row g-4">
                        @foreach($pair as $testimonial)
                        <div class="{{ $pair->count() === 1 ? 'col-lg-6 mx-auto' : 'col-lg-6' }}">
                            <div class="bg-white rounded-5 p-5 h-100">
                                <p class="lh-lg mb-4">"{{ $testimonial->description }}"</p>
                                <div class="d-flex align-items-center gap-3">
                                    <img class="rounded-circle" src="{{ $testimonial->image_url }}" alt="{{ $testimonial->user_name }}" style="width: 60px; height: 60px; object-fit: cover;">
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
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-button-next mt-n5"><i class="fa-solid fa-angle-right"></i></div>
            <div class="swiper-button-prev mt-n5"><i class="fa-solid fa-angle-left"></i></div>
            <div class="swiper-pagination position-relative mt-4"></div>
        </div>

        @if($linkUrl)
        <div class="fw-500 text-center mt-4 wow fadeInUp">
            View On <a href="{{ $linkUrl }}" class="fw-600 link-primary link-offset-2 link-underline-opacity-100 link-underline-opacity-0-hover">{{ $linkText }}</a>
        </div>
        @endif
        @else
        <div class="text-center py-5">
            <p class="text-3 text-body-secondary mb-0">No guest testimonials are available yet. Please check back soon.</p>
        </div>
        @endif
    </div>
</section>

@once
@push('styles')
<style>
    .testimonial-swiper .swiper-button-next,
    .testimonial-swiper .swiper-button-prev {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .testimonial-swiper .swiper-button-disabled {
        pointer-events: auto;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('click', function (event) {
        const nextButton = event.target.closest('.testimonial-swiper .swiper-button-next');
        const prevButton = event.target.closest('.testimonial-swiper .swiper-button-prev');

        if (!nextButton && !prevButton) {
            return;
        }

        const slider = (nextButton || prevButton).closest('.testimonial-swiper');

        if (!slider || !slider.swiper) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        if (nextButton) {
            slider.swiper.slideNext();
        } else {
            slider.swiper.slidePrev();
        }

        if (slider.swiper.autoplay) {
            slider.swiper.autoplay.start();
        }
    }, true);
</script>
@endpush
@endonce
