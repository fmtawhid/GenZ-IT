<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Traits\GetGlobalInformationTrait;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Modules\Currency\app\Models\MultiCurrency;

class CheckOutController extends Controller
{
    use GetGlobalInformationTrait;
    function index(Request $request)
    {

        $getAway = $request->input('getaway');

        $products = Cart::content();

        foreach ($products as $product) {
            if (in_array($product->id, session()->get('enrollments'))) {
                return redirect()->route('cart')->with(['messege' => __('Error occurred please try agin'), 'alert-type' => 'error']);
            }
            if (in_array($product->id, session()->get('enrollments'))) {
                return redirect()->route('cart')->with(['messege' => __('Error occurred please try agin'), 'alert-type' => 'error']);
            }
        }

        $cartTotal = $this->cartTotal();
        $discountPercent = Session::has('offer_percentage') ? Session::get('offer_percentage') : 0;
        $discountAmount = ($cartTotal * $discountPercent) / 100;
        $total = currency($cartTotal - $discountAmount);
        $coupon = Session::has('coupon_code') ? Session::get('coupon_code') : '';

        $payable_amount = $cartTotal - $discountAmount;
        Session::put('payable_amount', $payable_amount);
        $user = userAuth();

        $basic_payment = $this->get_basic_payment_info();
        $payment_setting = $this->get_payment_gateway_info();

        /**start razorpay setting */
        $razorpay_calculate_charge = $this->calculate_payable_charge($payable_amount, 'razorpay');




        $getway = $request->input('gateway');

        if($getway == 'bank'){
            $gatewayCharge = 0; 
        }else{
            $gatewayCharge = number_format($payable_amount * 0.01, 1);
        }

        $request->session()->put('pay_charge', $gatewayCharge);



        /**end flutterwave setting */

        /**start paystack setting */
        $paystack_calculate_charge = $this->calculate_payable_charge($payable_amount, 'paystack');

        $paystack_credentials = (object) [
            'country_code' => $paystack_calculate_charge->country_code,
            'currency_code' => $paystack_calculate_charge->currency_code,
            'payable_with_charge' => $paystack_calculate_charge->payable_with_charge,
            'paystack_public_key' => $payment_setting->paystack_public_key,
            'paystack_secret_key' => $payment_setting->paystack_secret_key,
            'paystack_status' => $payment_setting->paystack_status,
            'paystack_image' => $payment_setting->paystack_image,
        ];
        /**end paystack setting */

        $basic_payment = $this->get_basic_payment_info();


        return view('frontend.pages.checkout')->with([
            'products' => $products,
            'total' => $total,
            'discountAmount' => $discountAmount,
            'discountPercent' => $discountPercent,
            'coupon' => $coupon,
            'basic_payment' => $basic_payment,
            'payable_amount' => $payable_amount,
            'payment_setting' => $payment_setting,
            'paystack_credentials' => $paystack_credentials,
            'user' => $user,
            'strip_key' => $basic_payment->stripe_key,
            'gatewayCharge'=> $gatewayCharge,
            'getway' => $getway
        ]);     
    }

    function cartTotal()
    {
        $cartTotal = 0;

        $cartItems = Cart::content();
        foreach ($cartItems as $key => $cartItem) {
            $cartTotal += $cartItem->price;
        }

        return $cartTotal;
    }

}
