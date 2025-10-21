@extends('frontend.layouts.master')
@section('meta_title', __('All Instructors') . ' || ' . $setting->app_name)
@section('contents')
    <!-- instructor-area -->
    <section class="mt-5">
        <div class="container">
            <div class="row row-cols-2 row-cols-md-3 g-3">
                @foreach ($instructors as $index => $instructor)
                    @if ($index < 4)
                        <div class="col">
                            <div class="card mb-3" style="max-width: 540px;">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img class="img-fluid" src="{{ asset($instructor->image) }}" alt="img="img-fluid rounded-start" />
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title"><a href="{{ route('instructor-details', $instructor->id) }}">{{ $instructor->name }}</a></h5>
                                            <span  class="card-text">{{ $instructor->job_title }}</span>
                                            <span  class="card-text">{{ $instructor->short_bio }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
    

            <nav class="pagination__wrap mt-25">
                {{ $instructors->links() }}
            </nav>
        </div>
    </section>
    <!-- instructor-area-end -->
@endsection
