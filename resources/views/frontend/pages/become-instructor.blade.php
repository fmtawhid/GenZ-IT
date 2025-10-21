@extends('frontend.layouts.master')
@section('meta_title', 'Become Instructor'. ' || ' . $setting->app_name)
@section('contents')
    <!-- breadcrumb-area-end -->

    <!-- singUp-area -->
    <section class="singUp-area section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="singUp-wrap">
                        <h2 class="title">{{ __('Apply to become an instructor') }}</h2>
                        <!--<div class="normal-text">-->
                        <!--    {!! clean($instructorRequestSetting?->instructions) !!}-->
                        <!--</div>-->
                        <form method="POST" action="{{ route('become-instructor.create') }}" class="account__form" enctype="multipart/form-data">
                            @csrf
                            <!-- g-recaptcha -->
                            @if (Cache::get('setting')->recaptcha_status === 'active')
                            <div class="form-grp mt-3">
                                <div class="g-recaptcha" data-sitekey="{{ Cache::get('setting')->recaptcha_site_key }}"></div>
                            </div>
                            @endif
                            <button type="submit" class="btn btn-two arrow-btn">{{ __('Submit for Review') }}<img
                                    src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                                    class="injectable"></button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- singUp-area-end -->
@endsection
