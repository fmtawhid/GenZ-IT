<style>
    /* For mobile screens */
    @media (max-width: 768px) {
        .swiper-wrapper {
            display: flex;
            flex-wrap: nowrap;
        }

        .swiper-slide {
            width: 25%;
            /* Adjust to display 4 items */
            box-sizing: border-box;
        }

        .swiper-button-prev,
        .swiper-button-next {
            display: block;
        }
    }

    /* For larger screens, reset to default display */
    @media (min-width: 769px) {
        .swiper-slide {
            width: auto;
            /* Default width for larger screens */
        }
    }
</style>

<section style="position: relative;" class="w-100" id="small-banner">
    <a href="{{ $banner->banner_link }}">
        <img class="w-100" style="min-height: 80px;" src="{{ asset($banner->banner_background) }}" alt="">
    </a>
    <button onclick="hideSmallBanner()"
        style="position: absolute; top: .3rem; right: .3rem; border: none; background: transparent; color: #fff;"><i
            class="fa-solid fa-x"></i></button>
</section>


<div class="bg-black">
    <section class="banner-area banner-bg tg-motion-effects" data-background="{{ asset($hero->hero_background) }}">
        <div class="container">
            <div class="">
                <div class="col-xl-5 col-lg-12">
                    <div class="banner__content">
                        <h3 class="title tg-svg text-title" data-aos="fade-right" data-aos-delay="400">
                            {!! clean(processText($hero->translation?->title)) !!}
                        </h3>
                        <p data-aos="fade-right" class="text-title" data-aos-delay="600">{!! clean(processText($hero->translation?->sub_title)) !!}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="py-5 d-none d-md-block">
                        <div class="swiper mySwiper33">
                            <div class="swiper-wrapper">
                                @foreach ($trendingCategories as $category)
                                    <div class="swiper-slide">
                                        <div class="categories__item">
                                            <a target="{{ $category->target }}"
                                                href="{{ route('courses', ['main_category' => $category->slug]) }}">
                                                <img src="{{ asset($category->icon) }}" alt="">
                                                <span class="name">{{ $category->translation->name }} <i
                                                        class="fa-solid fa-arrow-right"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="categories-button-prev circle-button circle-button-left"><i
                                    class="fa-solid fa-chevron-left"></i></button>
                            <button class="categories-button-next circle-button circle-button-right"><i
                                    class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: .5rem;" class="d-md-none">
                        @foreach ($trendingCategories as $category)
                            <div >
                                <div class="categories__item">
                                    <a target="{{ $category->target }}"
                                        href="{{ route('courses', ['main_category' => $category->slug]) }}">
                                        <img src="{{ asset($category->icon) }}" alt="">
                                        <span class="text-white">{{ $category->translation->name }} <i class="fa-solid fa-arrow-right"></i></span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper33", {
        slidesPerView: 3,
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
                slidesPerView: 4,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 5,
                spaceBetween: 40,
            },
            1024: {
                slidesPerView: 6,
                spaceBetween: 50,
            },
        },
    });
</script>





<script>
    const hideSmallBanner = () => {
        document.getElementById('small-banner').style.display = "none";
    }
</script>
