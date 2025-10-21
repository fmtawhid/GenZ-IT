@extends('frontend.layouts.master')
@section('meta_title', 'Order Fail'. ' || ' . $setting->app_name)

@section('contents')
    <!-- checkout-area -->
    <div class="checkout__area section-py-120">
        <div class="container">
            <div class="row">
                <div class="text-center">
                    <img src="{{ asset('uploads/website-images/fail.png') }}" alt="">
                    <h6 class="mt-2">{{ __('Your order has been fail') }}</h6>
                    <p>{{ __('Please try again for more details connect with us') }}</p>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-primary">{{ __('Go to Dashboard') }}</a>
                </div>     
            </div>
        </div>
    </div>
@endsection
