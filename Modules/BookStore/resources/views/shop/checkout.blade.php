@extends('frontend.layouts.master')

@section('meta_title', 'Book Store Educatum school')
@section('meta_description', 'Meta Description')
@section('meta_keywords', '')

@section('contents')
    <div class="checkout__area section-py-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="d-md-flex gap-4">
                        <img src="{{ asset($product->image) }}" alt="payment">
                        <h4>{{ $product->title }}</h4>
                    </div>
                    <div style="border-bottom: 1px solid gray;" class="py-3"></div>
                </div>
                <div class="col-lg-4">
                    <div class="cart__collaterals-wrap payment_slidebar">
                        <h2 class="title">{{ __('Cart totals') }}</h2>
                        <ul class="list-wrap pb-0" id="cart-totals">
                            <li>{{ __('Sub Total') }}<span class="amount" id="subtotal">{{ $product->price }} ৳</span></li>
                            <li>{{ __('Gateway Charge') }} <span class="amount"
                                    id="gateway-charge">{{ number_format($product->price * 0.01, 1) }} ৳</span></li>
                            <li>{{ __('Delivery Charge') }} <span class="amount" id="delivery-charge">0 ৳</span></li>
                            <li>{{ __('Total') }} <span class="amount"
                                    id="total">{{ $product->price + number_format($product->price * 0.01, 1) }} ৳</span>
                            </li>
                            @if ($product->ispdf == 2)
                            <form method="POST">
                                @csrf
                                <div class="form-group my-2">
                                    <label for="mobile">Mobile Number</label>
                                    <input type="text" name="mobile" class="w-100 border p-2"
                                        placeholder="Enter your mobile number" required>
                                </div>
                                <input class="d-none"  name="total_amount" type="text" value="{{$product->price}}">

                                <div class="text-center my-2">
                                    <button type="submit" class="btn btn-primary">Pay Now</button>
                                </div>
                            </form>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            @if ($product->ispdf == 1)
                <form method="POST" class="col-lg-8" id="checkout-form">
                    @csrf
                    <div class="form-group">
                        <label for="delivery-option">Delivery Option</label>
                        <select name="delivery_option" id="delivery-option" class="w-100 border p-2"
                            onchange="updateDeliveryCharge()">
                            <option selected value="dhaka">In Dhaka City</option>
                            <option value="outside">Outside of Dhaka City</option>
                        </select>
                    </div>

                    <div class="form-group my-2">
                        <label for="city">City</label>
                        <input type="text" name="city" class="w-100 border p-2" placeholder="Enter your city"
                            required>
                    </div>

                    <div class="form-group my-2">
                        <label for="address">Address</label>
                        <textarea name="address" class="w-100 border p-2" style="height: 100px;" placeholder="Enter your address" required></textarea>
                    </div>
                    <div class="form-group my-2">
                        <label for="mobile">Mobile Number</label>
                        <input type="text" name="mobile" class="w-100 border p-2"
                            placeholder="Enter your mobile number" required>
                    </div>
                    <input class="d-none"  name="total_amount" type="text" value="{{$product->price}}">

                    <div class="text-center my-2">
                        <button type="submit" class="btn btn-primary">Pay Now</button>
                    </div>

                </form>
            @endif

        </div>
    </div>

    <script>
        function updateDeliveryCharge() {
            const deliveryOption = document.getElementById('delivery-option').value;
            const subtotal = parseFloat(document.getElementById('subtotal').innerText);
            const gatewayCharge = parseFloat(document.getElementById('gateway-charge').innerText);
            let deliveryCharge = 0;

            if (deliveryOption === 'dhaka') {
                deliveryCharge = 60;
            } else if (deliveryOption === 'outside') {
                deliveryCharge = 100;
            }

            document.getElementById('delivery-charge').innerText = deliveryCharge + ' ৳';

            const total = subtotal + gatewayCharge + deliveryCharge;
            document.getElementById('total').innerText = total + ' ৳';
            document.getElementById('total_amount').value = total;
        }

        updateDeliveryCharge();
    </script>
@endsection
