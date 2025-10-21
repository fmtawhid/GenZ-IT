@extends('frontend.layouts.master')
@section('meta_title', 'Reset Password || ' . $setting->app_name)

@section('contents')

<section class="reset-password-area section-py-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8">
                <div class="reset-password-wrap">
                    <h2 class="title">{{ __('Reset Your Password') }}</h2>
                    <form method="POST" action="{{ route('reset-password') }}" class="account__form">
                        @csrf
                        <div class="form-grp">
                            <label for="new_password">{{ __('New Password') }} <code>*</code></label>
                            <input id="new_password" type="password" placeholder="Enter new password" name="new_password">
                            <x-frontend.validation-error name="new_password" />
                        </div>

                        <div class="form-grp">
                            <label for="new_password_confirmation">{{ __('Confirm Password') }} <code>*</code></label>
                            <input id="new_password_confirmation" type="password" placeholder="Confirm new password" name="new_password_confirmation">
                            <x-frontend.validation-error name="new_password_confirmation" />
                        </div>

                        <button type="submit" class="btn btn-two arrow-btn">{{ __('Reset Password') }}<img
                                src="{{ asset('frontend/img/icons/right_arrow.svg') }}" alt="img"
                                class="injectable"></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
