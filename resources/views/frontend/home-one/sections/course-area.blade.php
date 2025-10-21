<section class="courses-area section-pt-120 section-pb-90" data-background="{{ asset($hero->banner_background) }}">
    <div class="container">
        <div class="section__title-wrap">
            <div class="row justify-content-center gap-3">
                <div class="col-lg-10 col-xl-8">
                    <div class="section__title text-center mb-40">
                        {{-- <span class="sub-title">{{ __('শীর্ষ শ্রীর কোর্স') }}</span> --}}
                        <h2 class="title text-title">{{ __('আমাদের অভিজ্ঞ শিক্ষকদের দ্বারা পরিচালিত কোর্সগুলি দেখুন') }}
                        </h2>
                        <p class="desc text-title">
                            {{ __('আমাদের শিক্ষকদের দক্ষতায় নির্মিত কোর্সগুলি অন্বেষণ করুন এবং দক্ষতা অর্জনের সুযোগ গ্রহণ করুন') }}
                        </p>
                    </div>
                    <div class="courses__nav">
                        <ul class="nav nav-tabs" id="courseTab" role="tablist">
                            @php
                                $allCoursesIds = json_decode(
                                    $featuredCourse?->all_category_ids ? $featuredCourse->all_category_ids : '[]',
                                );
                                $allCourses = App\Models\Course::with('category.translation', 'instructor:id,name')
                                    ->whereIn('id', $allCoursesIds)
                                    ->withCount([
                                        'reviews as avg_rating' => function ($query) {
                                            $query->select(DB::raw('coalesce(avg(rating), 0)'));
                                        },
                                    ])
                                    ->withCount('enrollments')
                                    ->get();
                            @endphp
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="all-tab" data-bs-toggle="tab"
                                    data-bs-target="#all-tab-pane" type="button" role="tab"
                                    aria-controls="all-tab-pane" aria-selected="true">
                                    {{ __('All Courses') }}
                                </button>
                            </li>
                            @if ($featuredCourse?->category_one_status == 1)
                                <li class="nav-item" role="presentation">
                                    @php
                                        $categoryOne = Modules\Course\app\Models\CourseCategory::with(['translation'])
                                            ->where('id', $featuredCourse->category_one)
                                            ->first();
                                        $categoryOneIds = json_decode($featuredCourse->category_one_ids);
                                        $categoryOneCourses = App\Models\Course::with(
                                            'category.translation',
                                            'instructor:id,name',
                                        )
                                            ->whereIn('id', $categoryOneIds)
                                            ->withCount([
                                                'reviews as avg_rating' => function ($query) {
                                                    $query->select(DB::raw('coalesce(avg(rating), 0)'));
                                                },
                                            ])
                                            ->withCount('enrollments')
                                            ->get();
                                    @endphp
                                    <button class="nav-link" id="design-tab" data-bs-toggle="tab"
                                        data-bs-target="#design-tab-pane" type="button" role="tab"
                                        aria-controls="design-tab-pane" aria-selected="false">
                                        {{ $categoryOne && $categoryOne->translation ? $categoryOne->translation->name : 'N/A' }}
                                    </button>
                                </li>
                            @endif
                            @if ($featuredCourse?->category_two_status == 1)
                                <li class="nav-item" role="presentation">
                                    @php
                                        $categoryTwo = Modules\Course\app\Models\CourseCategory::with(['translation'])
                                            ->where('id', $featuredCourse->category_two)
                                            ->first();
                                        $categoryTwoIds = json_decode($featuredCourse->category_two_ids);
                                        $categoryTwoCourses = App\Models\Course::with(
                                            'category.translation',
                                            'instructor:id,name',
                                        )
                                            ->whereIn('id', $categoryTwoIds)
                                            ->withCount([
                                                'reviews as avg_rating' => function ($query) {
                                                    $query->select(DB::raw('coalesce(avg(rating), 0)'));
                                                },
                                            ])
                                            ->withCount('enrollments')
                                            ->get();
                                    @endphp

                                    <button class="nav-link" id="business-tab" data-bs-toggle="tab"
                                        data-bs-target="#business-tab-pane" type="button" role="tab"
                                        aria-controls="business-tab-pane" aria-selected="false">
                                        @if($categoryTwo && $categoryTwo->translation)
   										   		{{ $categoryTwo->translation->name }}
										@else
                                       			N/A
										@endif
                                    </button>
                                </li>
                            @endif

                            @if ($featuredCourse?->category_three_status == 1)
                                <li class="nav-item" role="presentation">
                                    @php
                                        $categoryThree = Modules\Course\app\Models\CourseCategory::with(['translation'])
                                            ->where('id', $featuredCourse->category_three)
                                            ->first();
                                        $categoryThreeIds = json_decode($featuredCourse->category_three_ids);
                                        $categoryThreeCourses = App\Models\Course::with(
                                            'category.translation',
                                            'instructor:id,name',
                                        )
                                            ->whereIn('id', $categoryThreeIds)
                                            ->withCount([
                                                'reviews as avg_rating' => function ($query) {
                                                    $query->select(DB::raw('coalesce(avg(rating), 0)'));
                                                },
                                            ])
                                            ->withCount('enrollments')
                                            ->get();
                                    @endphp
                                    <button class="nav-link" id="development-tab" data-bs-toggle="tab"
                                        data-bs-target="#development-tab-pane" type="button" role="tab"
                                        aria-controls="development-tab-pane" aria-selected="false">
                                     
                                      
                                       @if($categoryThree && $categoryThree->translation)
   										   		{{ $categoryThree->translation->name }}
										@else
                                       			N/A
										@endif
                                      
                                    </button>
                                </li>
                            @endif

                            @if ($featuredCourse?->category_four_status == 1)
                                <li class="nav-item" role="presentation">
                                    @php
                                        $categoryFour = Modules\Course\app\Models\CourseCategory::with(['translation'])
                                            ->where('id', $featuredCourse->category_four)
                                            ->first();
                                        $categoryFourIds = json_decode($featuredCourse->category_four_ids);
                                        $categoryFourCourses = App\Models\Course::with(
                                            'category.translation',
                                            'instructor:id,name',
                                        )
                                            ->whereIn('id', $categoryFourIds)
                                            ->withCount([
                                                'reviews as avg_rating' => function ($query) {
                                                    $query->select(DB::raw('coalesce(avg(rating), 0)'));
                                                },
                                            ])
                                            ->withCount('enrollments')
                                            ->get();
                                    @endphp
                                    <button class="nav-link" id="categoryFour-tab" data-bs-toggle="tab"
                                        data-bs-target="#categoryFour-tab-pane" type="button" role="tab"
                                        aria-controls="categoryFour-tab-pane" aria-selected="false">
                                      {{ $categoryFour && $categoryFour->translation ? $categoryFour->translation->name : 'N/A' }}
                                    </button>
                                </li>
                            @endif

                            @if ($featuredCourse?->category_five_status == 1)
                                <li class="nav-item" role="presentation">
                                    @php
                                        $categoryFive = Modules\Course\app\Models\CourseCategory::with(['translation'])
                                            ->where('id', $featuredCourse->category_five)
                                            ->first();
                                        $categoryFiveIds = json_decode($featuredCourse->category_five_ids);
                                        $categoryFiveCourses = App\Models\Course::with(
                                            'category.translation',
                                            'instructor:id,name',
                                        )
                                            ->whereIn('id', $categoryFiveIds)
                                            ->withCount([
                                                'reviews as avg_rating' => function ($query) {
                                                    $query->select(DB::raw('coalesce(avg(rating), 0)'));
                                                },
                                            ])
                                            ->withCount('enrollments')
                                            ->get();
                                    @endphp
                                    <button class="nav-link"  id="development-tab" data-bs-toggle="tab"
                                        data-bs-target="#categoryFive-tab-pane" type="button" role="tab"
                                        aria-controls="development-tab-pane" aria-selected="false">
                                        {{ $categoryFive->translation->name }}
                                    </button>
                                </li>
                            @endif

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-content" id="courseTabContent">
            <div style="position: relative;" class="tab-pane fade show active" id="all-tab-pane" role="tabpanel"
                aria-labelledby="all-tab" tabindex="0">
                <div class="swiper mySwiper3">
                    <div class="swiper-wrapper">
                        @foreach ($allCourses ?? [] as $course)
                            <div class="swiper-slide">
                                <div class="courses__item shine__animate-item">
                                    <div class="courses__item-thumb">
                                        <a href="{{ route('course.show', $course->slug) }}" class="shine__animate-link">
                                            <img class="rounded-no" src="{{ asset($course->thumbnail) }}"
                                                alt="img">
                                        </a>
                                    </div>
                                    <div  class="cursor-pointer courses__item-content">
                                        <ul class="courses__item-meta list-wrap" onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
                                            <li class="courses__item-tag">
                                                <a href="{{ route('courses', ['category' => $course->category->id]) }}">{{ $course->category->translation->name }}</a>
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


                                        <div class="text-end d-flex justify-content-end align-items-center gap-4 my-3">
                                            @if ($course->price == 0)
                                                <h5 class="price text-price">{{ __('Free') }}</h5>
                                            @elseif ($course->price > 0 && $course->discount > 0)
                                                <del class="text-danger ">{{ currency($course->price) }}</del>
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
                                                        Enroll Now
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
                <button class=" free-button-prev3 circle-button circle-button-left"><i
                        class="fa-solid fa-chevron-left"></i></button>
                <button class="free-button-next3 circle-button circle-button-right"><i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>

            <div style="position: relative;" class="tab-pane fade" id="design-tab-pane" role="tabpanel"
                aria-labelledby="design-tab-pane" tabindex="0">
                <div class="swiper mySwiper3">
                    <div class="swiper-wrapper">
                        @foreach ($categoryOneCourses ?? [] as $course)
                            <div class="swiper-slide">
                                <div class="courses__item shine__animate-item">
                                    <div class="courses__item-thumb">
                                        <a href="{{ route('course.show', $course->slug) }}"
                                            class="shine__animate-link">
                                            <img src="{{ asset($course->thumbnail) }}" alt="img">
                                        </a>
                                    </div>
                                    <div class="cursor-pointer courses__item-content">
                                        <ul class="courses__item-meta list-wrap"  onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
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
                                        <p class="author text-title">{{ __('By') }} <a class="text-title"
                                                href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                        </p>


                                        <div class="text-end ">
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
                                                        Enroll Now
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
                <button class=" free-button-prev3 circle-button circle-button-left"><i
                        class="fa-solid fa-chevron-left"></i></button>
                <button class="free-button-next3 circle-button circle-button-right"><i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>

            <div style="position: relative;" class="tab-pane fade" id="business-tab-pane" role="tabpanel"
                aria-labelledby="business-tab-pane" tabindex="0">
                <div class="swiper mySwiper3">
                    <div class="swiper-wrapper">
                        @foreach ($categoryTwoCourses ?? [] as $course)
                            <div class="swiper-slide">
                                <div class="courses__item shine__animate-item">
                                    <div class="courses__item-thumb">
                                        <a href="{{ route('course.show', $course->slug) }}"
                                            class="shine__animate-link">
                                            <img src="{{ asset($course->thumbnail) }}" alt="img">
                                        </a>
                                    </div>
                                    <div class="cursor-pointer courses__item-content" >
                                        <ul class="courses__item-meta list-wrap" onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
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
                                        <p class="author">{{ __('By') }} <a class="text-title" href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                        </p>


                                        <div class="text-end ">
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
                                                        Enroll Now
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
                <button class=" free-button-prev3 circle-button circle-button-left"><i
                        class="fa-solid fa-chevron-left"></i></button>
                <button class="free-button-next3 circle-button circle-button-right"><i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>

            <div style="position: relative;" class="tab-pane fade" id="development-tab-pane" role="tabpanel"
                aria-labelledby="development-tab-pane" tabindex="0">
                <div class="swiper mySwiper3">
                    <div class="swiper-wrapper">
                        @foreach ($categoryThreeCourses ?? [] as $course)
                            <div class="swiper-slide">
                                <div class="courses__item shine__animate-item">
                                    <div class="courses__item-thumb">
                                        <a href="{{ route('course.show', $course->slug) }}"
                                            class="shine__animate-link">
                                            <img src="{{ asset($course->thumbnail) }}" alt="img">
                                        </a>
                                    </div>
                                    <div class="cursor-pointer courses__item-content" >
                                        <ul class="courses__item-meta list-wrap" onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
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
                                        <p class="author">{{ __('By') }} <a
                                                href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                        </p>
                                        <div class="text-end ">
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
                                                        Enroll Now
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
                <button class=" free-button-prev3 circle-button circle-button-left"><i
                        class="fa-solid fa-chevron-left"></i></button>
                <button class="free-button-next3 circle-button circle-button-right"><i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>

            <div style="position: relative;" class="tab-pane fade" id="categoryFour-tab-pane" role="tabpanel"
                aria-labelledby="categoryFour-tab-pane" tabindex="0">
                <div class="swiper mySwiper3">
                    <div class="swiper-wrapper">
                        @foreach ($categoryFourCourses ?? [] as $course)
                            <div class="swiper-slide">
                                <div class="courses__item shine__animate-item">
                                    <div class="courses__item-thumb">
                                        <a href="{{ route('course.show', $course->slug) }}"
                                            class="shine__animate-link">
                                            <img src="{{ asset($course->thumbnail) }}" alt="img">
                                        </a>
                                    </div>
                                    <div class="cursor-pointer courses__item-content" >
                                        <ul class="courses__item-meta list-wrap" onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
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
                                        <p class="author">{{ __('By') }} <a
                                                href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                        </p>
                                        <div class="text-end ">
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
                                                        Enroll Now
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
                <button class=" free-button-prev3 circle-button circle-button-left"><i
                        class="fa-solid fa-chevron-left"></i></button>
                <button class="free-button-next3 circle-button circle-button-right"><i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>

            <div style="position: relative;" class="tab-pane fade" id="categoryFive-tab-pane" role="tabpanel"
                aria-labelledby="categoryFive-tab-pane" tabindex="0">
                <div class="swiper mySwiper3">
                    <div class="swiper-wrapper">
                        @foreach ($categoryFiveCourses ?? [] as $course)
                            <div class="swiper-slide">
                                <div class="courses__item shine__animate-item">
                                    <div class="courses__item-thumb">
                                        <a href="{{ route('course.show', $course->slug) }}"
                                            class="shine__animate-link">
                                            <img src="{{ asset($course->thumbnail) }}" alt="img">
                                        </a>
                                    </div>
                                    <div class="cursor-pointer courses__item-content">
                                        <ul class="courses__item-meta list-wrap"  onclick="window.location.href='{{ route('course.show', $course->slug) }}'">
                                            <li class="courses__item-tag">
                                                <a
                                                    href="{{ route('courses', ['category' => $course->category->id]) }}">{{ $course->category->translation->name }}</a>
                                            </li>
                                            <li class="avg-rating"><i class="fas fa-star"></i>
                                                {{ number_format($course->avg_rating, 1) ?? 0 }}
                                            </li>
                                        </ul>
                                        <h5 class="title"><a
                                                href="{{ route('course.show', $course->slug) }}">{{ truncate($course->title, 50) }}</a>
                                        </h5>
                                        <p class="author">{{ __('By') }} <a
                                                href="{{ route('instructor-details', ['id' => $course->instructor->id, 'slug' => Str::slug($course->instructor->name)]) }}">{{ $course->instructor->name }}</a>
                                        </p>
                                        <div class="text-end ">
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
                                                        Enroll Now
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
                <button class=" free-button-prev3 circle-button circle-button-left"><i
                        class="fa-solid fa-chevron-left"></i></button>
                <button class="free-button-next3 circle-button circle-button-right"><i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>

        </div>
    </div>
</section>



<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper3", {
        slidesPerView: 1,
        spaceBetween: 5,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".free-button-next3",
            prevEl: ".free-button-prev3",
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
