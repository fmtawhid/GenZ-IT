@extends('frontend.layouts.master')
@section('meta_title', 'Verify OTP'. ' || ' . $setting->app_name)

@section('contents')


<!-- OTP verification form -->
<section class="singUp-area section-py-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8">
                <div class="otp-verification-wrap">
                    <h2 class="title">{{ __('Enter the OTP sent to your email') }}</h2>

                    <form method="POST" action="{{ route('verify-otp') }}" class="account__form">
                        @csrf
                        <div class="form-grp">
                            <label for="otp">{{ __('OTP') }} <code>*</code></label>
                            <input id="otp" type="text" placeholder="Enter OTP" name="otp">
                            <x-frontend.validation-error name="otp" />
                        </div>

                        <button type="submit" class="btn btn-two arrow-btn">{{ __('Verify OTP') }}<img
                                src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                                class="injectable"></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
