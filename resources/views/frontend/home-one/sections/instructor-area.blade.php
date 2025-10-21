{{-- @php
    dd($selectedInstructors);
@endphp --}}



<style>
    .grid-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .card {
        border: none;
        border-radius: 5px;
        background-color: transparent;
        display: flex;
        align-items: center;

        border: .5px solid rgb(171, 164, 164);
        /* box-shadow: 0 4px 8px rgba(226, 211, 211, 0.2); */
        flex-direction: row;
        background-color: rgba(255, 255, 255, 0.082);
        backdrop-filter: blur;
    }

    .card img {
        border-radius: 10px;
        height: 120px;
        width: auto;
        margin-left: auto;
    }

    @media (max-width: 992px) {
        .grid-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    h3 {
        font-size: 28px;
    }

    .card-title {
        color: #2d2d2d
    }

    .card-subtitle {
        font-size: 24px;
        color: #A0AEC0;
        margin-top: 4px;
    }


    @media (max-width: 576px) {
        .grid-container {
            grid-template-columns: 1fr;
        }
    }




   
</style>



<section class="instructor__area" style="position: relative;">
    <div class="container">
        <div class="section__title">
            <h2 class="title text-center">{!! clean(processText($featuredInstructorSection->translation?->title)) !!}</h2>
        </div>
        <div class="gradient-box"></div>
        <p class="text-center">{!! clean(processText($featuredInstructorSection->translation?->sub_title)) !!}</p>
        <div class="container mt-5">
            <div class="grid-container">
                @foreach ($selectedInstructors as $index => $instructor)
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><a
                                    href="{{ route('instructor-details', $instructor->id) }}">{{ $instructor->name }}</a>
                            </h5>
                            <h4 class="card-subtitle">
                                <p class="card-text">{{ $instructor->job_title }}</p>
                            </h4>
                            <h6 class="avg-rating">
                                <i class="fas fa-star"></i>
                                {{ number_format($instructor->courses->avg('avg_rating'), 1) }} {{ __('Ratings') }}
                            </h6>
                        </div>
                        <img src="{{ asset($instructor->image) }}" alt="Sample Image">
                    </div>
                @endforeach
            </div>
        </div>

    </div>
    </div>
    </div>
    </div>
</section>
<section class="mb-5">
    <div class="container">
        <div class="section__title mb-15">
            <h2 class="title text-center">পার্টনার ইন্সট্রাক্টর</h2>
        </div>

        <div class="container mt-5">
            <div class="grid-container">
                @foreach ($pinstructor as $index => $instructor)
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><a href="javascript:;">{{ $instructor->name }}</a>
                            </h5>
                            <h4 class="card-subtitle">
                                <p class="card-text">{{ $instructor->bio }}</p>
                            </h4>
                        </div>
                        <img src="{{ asset($instructor->photo) }}" alt="Sample Image">
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    </div>
    </div>
</section>
