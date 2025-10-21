@extends('frontend.layouts.master')
@section('meta_title', 'Checkout' . ' || ' . $setting->app_name)
@section('contents')




    <!-- checkout-area -->
    <div class="checkout__area section-py-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div id="show_currency_notifications">
                        @php
                            $BasicPaymentSupportedCurrenyListEnum =
                                \Modules\BasicPayment\app\Enums\BasicPaymentSupportedCurrenyListEnum::class;
                            $PaymentGatewaySupportedCurrenyListEnum =
                                \Modules\PaymentGateway\app\Enums\PaymentGatewaySupportedCurrenyListEnum::class;
                        @endphp
                        @if (session()->has('show_stripe_currency') && session()->get('show_stripe_currency'))
                            <div class="alert alert-warning">
                                Stripe {{ __('Support only those type of currencies') }} :
                                {{ is_array($BasicPaymentSupportedCurrenyListEnum::getStripeSupportedCurrencies()['all_currency_codes'])
                                    ? implode(', ', $BasicPaymentSupportedCurrenyListEnum::getStripeSupportedCurrencies()['all_currency_codes'])
                                    : '' }}
                            </div>
                        @endif
                        @if (session()->has('show_mollie_currency') && session()->get('show_mollie_currency'))
                            <div class="alert alert-warning">
                                {{ __('Mollie') }} {{ __('Support only those type of currencies') }} :
                                {{ is_array($PaymentGatewaySupportedCurrenyListEnum::getMollieSupportedCurrencies())
                                    ? implode(', ', $PaymentGatewaySupportedCurrenyListEnum::getMollieSupportedCurrencies())
                                    : '' }}
                            </div>
                        @endif
                        @if (session()->has('show_paypal_currency') && session()->get('show_paypal_currency'))
                            <div class="alert alert-warning">
                                {{ __('Paypal ') }} {{ __('Support only those type of currencies') }} :
                                {{ is_array($BasicPaymentSupportedCurrenyListEnum::getPaypalSupportedCurrencies())
                                    ? implode(', ', $BasicPaymentSupportedCurrenyListEnum::getPaypalSupportedCurrencies())
                                    : '' }}
                            </div>
                        @endif
                        @if (session()->has('show_instamojo_currency') && session()->get('show_instamojo_currency'))
                            <div class="alert alert-warning">
                                {{ __('Instamojo ') }} {{ __('Support only those type of currencies') }} :
                                {{ is_array($PaymentGatewaySupportedCurrenyListEnum::getInstamojoSupportedCurrencies())
                                    ? implode(', ', $PaymentGatewaySupportedCurrenyListEnum::getInstamojoSupportedCurrencies())
                                    : '' }}
                            </div>
                        @endif
                    </div>

                   
                    <div class="wsus__payment_area">
                        <div class="row">
                            @if (Session::get('payable_amount') > 0)
                               

                                @if ($basic_payment->paypal_status == 'active')
                                    <div class="col-lg-3 col-6 col-sm-4">
                                        <a class="wsus__single_payment" href="/checkout">
                                            <img src="{{ asset($basic_payment->paypal_image) }}" alt="Pay with SSLCMZ" style="{{$getway == "" ? "border: 5px solid #03AA43" : ""}}"  class="img-fluid w-100">
                                        </a>
                                    </div>
                                @endif

                                @if ($basic_payment->bank_status == 'active')
                                    <div class="col-lg-3 col-6 col-sm-4">
                                        <a class="wsus__single_payment"
                                            href="/checkout?gateway=bank">
                                            <img style="{{$getway == "bank" ? "border: 5px solid #03AA43" : ""}}" src="{{ asset($basic_payment->bank_image) }}" alt="Pay with bank"  class="img-fluid w-100">
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cart__collaterals-wrap payment_slidebar">
                        <h2 class="title">{{ __('Cart totals') }}</h2>
                        <ul class="list-wrap pb-0">
                            <li>{{ __('Total Items') }}<span>{{ count(Cart::content()) }}</span></li>
                            <li>
                                @if (Session::has('coupon_code'))
                                    <p class="coupon-discount m-0">
                                        <span>{{ __('Discount') }}</span>
                                        <br>
                                        <small>{{ $coupon }} ({{ $discountPercent }} %)<a class="ms-2 text-danger"
                                                href="/remove-coupon">×</a></small>
                                    </p>
                                    <span class="discount-amount">{{ currency($discountAmount) }}</span>
                                @else
                                    <p class="coupon-discount m-0">
                                        <span>{{ __('Discount') }}</span>
                                    </p>
                                    <span class="discount-amount">{{ currency(0) }}</span>
                                @endif
                            </li>
                            <li>{{ __('Sub Total') }} <span class="amount">{{ $total }}</span></li>
                            <li>{{ __('Gateway Charge') }} <span class="amount"> {{ currency($gatewayCharge) }} </span></li>                          
                            <li>{{ __('Total') }} <span class="amount"> {{ currency($gatewayCharge + $payable_amount)  }}</span></li>
                            <li>
                                @if ($getway == "bank")
                                <button class="btn" data-bs-toggle="modal" data-bs-target="#bankModal">Pay Now</button>
                                @elseif( $gatewayCharge + $payable_amount == 0 && count(Cart::content()))
                               <form action="/payment-addon-success" method="POST">
                                @csrf
                                    <button class="btn">Join Now</button>
                               </form>
                                @else
                                <a class="btn" href="/pay">Pay Now</a>
                                @endif




                                
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- checkout-area-end -->
    

    @if ($basic_payment->bank_status == 'active')
        {{-- bank modal --}}
        <div class="payment_modal">
            <div class="modal fade" id="bankModal" tabindex="-1" aria-labelledby="bankModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="bankModalLabel">{{ __('Pay via direct bank') }}</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            {!! clean(nl2br($basic_payment->bank_information)) !!}

                            <form action="{{ route('pay-via-bank') }}" method="post">
                                @csrf

                                <!-- Bank Name -->
                                <div class="my-1 form-group">
                                    <label for="bank_name">{{ __('Bank Name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name"
                                        placeholder="{{ __('Your bank name') }}" required>
                                </div>

                                <!-- Account Number -->
                                <div class="my-1 form-group">
                                    <label for="account_number">{{ __('Account Number') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="account_number" name="account_number"
                                        placeholder="{{ __('Your bank account number') }}" required>
                                </div>

                                <!-- Routing Number -->
                                <div class="my-1 form-group">
                                    <label for="routing_number">{{ __('Routing Number') }}</label>
                                    <input type="text" class="form-control" id="routing_number" name="routing_number"
                                        placeholder="{{ __('Your bank routing number') }}">
                                </div>

                                <!-- Branch -->
                                <div class="my-1 form-group">
                                    <label for="branch">{{ __('Branch') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="branch" name="branch"
                                        placeholder="{{ __('Your bank branch name') }}" required>
                                </div>

                                <button class="mt-2 btn btn-primary">{{ __('Submit') }}</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
