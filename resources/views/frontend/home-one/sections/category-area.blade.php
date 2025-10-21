<style>
    .circle-button {
        position: absolute;
        top: 40%;
        z-index: 50;
        height: 50px;
        width: 50px;
        border-radius: 50%;
        color: white;
        background-color: rgba(118, 121, 124, 0.453);
        border: none;
    }

    .circle-button-right {
        right: -60px;
    }

    .circle-button-left {
        left: -60px;
    }

    @media only screen and (max-width: 600px) {
        .circle-button {
            position: unset;
            top: 0%;
            z-index: 50;
            height: 50px;
            width: 50px;
            border-radius: 50%;
            color: white;
            background-color: rgba(118, 121, 124, 0.453);
            border: none;
        }
    }


    /* Gradient Box on the Right (Top) */
    .gradient-box-right {
        position: absolute;
        right: 28%;
        top: 0;
        /* Aligns to the top */
        height: 200px;
        width: 200px;
        transform: rotate(12deg);
        border-radius: 1.5rem;
        /* 3xl */
        background: linear-gradient(to left, #06c39d, #04b9fb);
        /* from-blue-600 to-sky-400 */
        opacity: 0.5;
        filter: blur(10rem);
    }

    .dark .gradient-box-right {
        display: block;
        opacity: 0.3;
    }

    /* Gradient Box on the Left (Bottom) */
    .gradient-box-left {
        position: absolute;
        left: 28%;
        bottom: 0;
        height: 200px;
        width: 200px;
        transform: rotate(-12deg);
        /* Rotate in the opposite direction */
        border-radius: 1.5rem;
        /* 3xl */
        background: linear-gradient(to left, #f1047f, #c50303);
        /* from-blue-600 to-sky-400 */
        opacity: 0.5;
        filter: blur(10rem);
    }

    .dark .gradient-box-left {
        display: block;
        opacity: 0.3;
    }

    /* Large Screen Adjustments */
    @media (min-width: 1024px) {

        /* lg */
        .gradient-box-right {
            top: 11rem;
            /* Align right box slightly lower for large screens */
            right: -5rem;
            /* Adjust positioning */
            height: 18rem;
            /* 72 */
            width: 350px;
        }

        .gradient-box-left {
            bottom: 11rem;
            /* Align left box slightly higher for large screens */
            left: -5rem;
            /* Adjust positioning */
            height: 18rem;
            /* 72 */
            width: 350px;
        }
    }

    /* Extra Large Screen Adjustments */
    @media (min-width: 1280px) {

        /* xl */
        .gradient-box-right {
            height: 20rem;
            /* 80 */
            width: 500px;
        }

        .gradient-box-left {
            height: 20rem;
            /* 80 */
            width: 500px;
        }
    }
</style>


<section class="bg-black section-py-120" style="position: relative">
    <div class="gradient-box-right"></div>
    <div class="gradient-box-left"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-7">
                <div class="section__title text-center mb-40">
                    <h2 class="title text-title">{{ $freeCoursecontent->title }}</h2>
                    <p class="desc text-title">{{ $freeCoursecontent->sub_title }}</p>
                </div>
            </div>
        </div>



        <div style="position: relative;">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($freeCourse as $course)
                        <div class="swiper-slide">
                            <div class="courses__item shine__animate-item">
                                <div class="courses__item-thumb">
                                    <a href="{{ route('course.show', $course->slug) }}" class="shine__animate-link">
                                        <img class="rounded-none" src="{{ asset($course->thumbnail) }}" alt="img">
                                    </a>
                                </div>
                                <div class="cursor-pointer courses__item-content">
                                    <ul class="courses__item-meta list-wrap"
                                        onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
                                        <li class="courses__item-tag">
                                            <a
                                                href="{{ route('courses', ['category' => $course->category->id]) }}">{{ $course->category->translation->name }}</a>
                                        </li>
                                        <li class="avg-rating"><i class="fas fa-star"></i>
                                            {{ number_format($course->avg_rating, 1) ?? 0 }}
                                        </li>
                                    </ul>
                                    <h5 class="title text-title" style="height: 50px;"><a
                                            href="{{ route('course.show', $course->slug) }}">{{ truncate($course->title, 50) }}</a>
                                    </h5>
                                    <p class="author text-title">{{ __('By') }} <a
                                            href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                    </p>


                                    <div class="text-end">
                                        @if ($course->price == 0)
                                            <h5 class="price text-price">{{ __('Free') }}</h5>
                                        @elseif ($course->price > 0 && $course->discount > 0)
                                            <h5 class="price text-price">{{ currency($course->discount) }}</h5>
                                        @else
                                            <h5 class="price text-price">{{ currency($course->price) }}</h5>
                                        @endif
                                    </div>

                                    <div>
                                        @if (in_array($course->id, session('enrollments') ?? []))
                                            <div>
                                                <a href="{{ route('student.enrolled-courses') }}"
                                                    class="btn w-100 d-flex justify-content-center gap-3"
                                                    data-id="">
                                                    Enrolled
                                                    <i class="flaticon-arrow-right"></i>
                                                </a>
                                            </div>
                                        @elseif ($course->enrollments_count >= $course->capacity && $course->capacity != null)
                                            <div class="button">
                                                <a href="javascript:;"
                                                    class="btn w-100 d-flex justify-content-center gap-3"
                                                    data-id="{{ $course->id }}">
                                                    <span class="text">{{ __('Booked') }}</span>
                                                    <i class="flaticon-arrow-right"></i>
                                                </a>
                                            </div>
                                        @else
                                            <div>
                                                <a href="javascript:;" id="buy-now"
                                                    class="btn d-flex justify-content-center gap-3"
                                                    data-id="{{ $course->id }}">
                                                    ফ্রি ইনরোল করুন
                                                    <i class="flaticon-arrow-right"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <button class=" free-button-prev circle-button circle-button-left"><i
                    class="fa-solid fa-chevron-left"></i></button>
            <button class="free-button-next circle-button circle-button-right"><i
                    class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-7">
                <div class="section__title text-center mb-40">
                    <h2 class="title text-title">{{ $favoritecoursecontent->title }}</h2>
                    <p class="desc text-title">{{ $favoritecoursecontent->sub_title }}</p>
                </div>
            </div>
        </div>

        <div style="position: relative;">
            <div class="swiper mySwiper2">
                <div class="swiper-wrapper">
                    @foreach ($popularCourse as $course)
                        <div class="swiper-slide">
                            <div class="courses__item shine__animate-item">
                                <div class="courses__item-thumb">
                                    <a href="{{ route('course.show', $course->slug) }}" class="shine__animate-link">
                                        <img class="rounded-none" src="{{ asset($course->thumbnail) }}" alt="img">
                                    </a>
                                </div>
                                <div class="cursor-pointer courses__item-content">
                                    <ul class="courses__item-meta list-wrap"
                                        onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
                                        <li class="courses__item-tag">
                                            <a href="{{ route('courses', ['category' => $course->category->id]) }}">
                                                {{ optional($course->category->translation)->name ?? 'N/A' }}
                                            </a>
                                        </li>
                                        <li class="avg-rating"><i class="fas fa-star"></i>
                                            {{ number_format($course->avg_rating, 1) ?? 0 }}
                                        </li>
                                    </ul>
                                    <h5 class="title text-title" style="height: 50px;"><a
                                            href="{{ route('course.show', $course->slug) }}">{{ truncate($course->title, 50) }}</a>
                                    </h5>
                                    <p class="author text-title">{{ __('By') }} <a
                                            href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                    </p>


                                    <div class="text-end">
                                        @if ($course->price == 0)
                                            <h5 class="price text-price">{{ __('Free') }}</h5>
                                        @elseif ($course->price > 0 && $course->discount > 0)
                                            <h5 class="price text-price">{{ currency($course->discount) }}</h5>
                                        @else
                                            <h5 class="price text-price">{{ currency($course->price) }}</h5>
                                        @endif
                                    </div>

                                    <div>
                                        @if (in_array($course->id, session('enrollments') ?? []))
                                            <div>
                                                <a href="{{ route('student.enrolled-courses') }}"
                                                    class="btn w-100 d-flex justify-content-center gap-3"
                                                    data-id="">
                                                    Enrolled
                                                    <i class="flaticon-arrow-right"></i>
                                                </a>
                                            </div>
                                        @elseif ($course->enrollments_count >= $course->capacity && $course->capacity != null)
                                            <div class="button">
                                                <a href="javascript:;"
                                                    class="btn w-100 d-flex justify-content-center gap-3"
                                                    data-id="{{ $course->id }}">
                                                    <span class="text">{{ __('Booked') }}</span>
                                                    <i class="flaticon-arrow-right"></i>
                                                </a>
                                            </div>
                                        @else
                                            <div>
                                                <a href="javascript:;" id="buy-now"
                                                    class="btn d-flex justify-content-center gap-3"
                                                    data-id="{{ $course->id }}">
                                                    ইনরোল করুন
                                                    <i class="flaticon-arrow-right"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <button class=" free-button-prev2 circle-button circle-button-left"><i
                    class="fa-solid fa-chevron-left"></i></button>
            <button class="free-button-next2 circle-button circle-button-right"><i
                    class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
</section>





<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 5,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".free-button-next",
            prevEl: ".free-button-prev",
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 40,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 50,
            },
        },
    });
    var swiper = new Swiper(".mySwiper2", {
        slidesPerView: 1,
        spaceBetween: 5,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".free-button-next2",
            prevEl: ".free-button-prev2",
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 40,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 50,
            },
        },
    });
</script>
