<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BankInformationRequest;
use App\Jobs\DefaultMailJob;
use App\Mail\DefaultMail;
use App\Models\Course;
use App\Traits\GetGlobalInformationTrait;
use App\Traits\MailSenderTrait;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Modules\BasicPayment\app\Enums\BasicPaymentSupportedCurrenyListEnum;
use Modules\BasicPayment\app\Http\Controllers\FrontPaymentController;
use Modules\ClubPoint\app\Models\ClubPointHistory;
use Modules\Coupon\app\Models\Coupon;
use Modules\Coupon\app\Models\CouponHistory;
use Modules\Currency\app\Models\MultiCurrency;
use Modules\GlobalSetting\app\Models\EmailTemplate;
use Modules\Order\app\Models\Enrollment;
use Modules\Order\app\Models\Order;
use Modules\Order\app\Models\OrderItem;
use Modules\PaymentGateway\app\Enums\PaymentGatewaySupportedCurrenyListEnum;
use Modules\PaymentGateway\app\Http\Controllers\AddonPaymentController;
use Str;

class PaymentController extends Controller
{
    use GetGlobalInformationTrait, MailSenderTrait;
    public function pay_via_bank(BankInformationRequest $request)
    {
        $bankDetails = json_encode($request->only(['bank_name', 'account_number', 'routing_number', 'branch', 'transaction']));

        $user = userAuth();

        $order = Order::create([
            'invoice_id' => Str::random(10),
            'buyer_id' => $user->id,
            'status' => 'completed',
            'has_coupon' => Session::has('coupon_code') ? 1 : 0,
            'coupon_code' => Session::get('coupon_code'),
            'coupon_discount_percent' => Session::get('offer_percentage'),
            'coupon_discount_amount' => Session::get('coupon_discount_amount'),
            'payment_method' => 'Bank',
            'payment_status' => 'pending',
            'payable_amount' => Session::get('payable_amount'),
            'gateway_charge' => 0,
            'payable_with_charge' => $this->calculate_payable_charge(Session::get('payable_amount'), getSessionCurrency())->payable_with_charge,
            'paid_amount' => $this->calculate_payable_charge(Session::get('payable_amount'), getSessionCurrency())->payable_with_charge,
            'conversion_rate' => 1,
            'payable_currency' => getSessionCurrency(),
            'payment_details' => $bankDetails,
            'transaction_id' => Str::random(10),
            'commission_rate' => Cache::get('setting')->commission_rate,
        ]);

        foreach (Cart::content() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'price' => $item->price,
                'course_id' => $item->id,
                'commission_rate' => Cache::get('setting')->commission_rate,
            ]);
        }

        Session::forget([
            'after_success_url',
            'after_faild_url',
            'payable_amount',
            'gateway_charge',
            'after_success_gateway',
            'after_success_transaction',
            'subscription_plan_id',
            'payable_with_charge',
            'payable_currency',
            'subscription_plan_id',
            'paid_amount',
            'payment_details',
            'cart',
            'coupon_code',
            'offer_percentage',
            'coupon_discount_amount',
            'gateway_charge_in_usd'
        ]);

        $notification = trans('Payment Success.');
        $notification = ['messege' => $notification, 'alert-type' => 'success'];

        return redirect()->route('order-success')->with($notification);
    }



    public function pay()
    {
        $post_data = [
            'store_id' => env('SSLCOMMERZ_STORE_ID'),
            'store_passwd' => env('SSLCOMMERZ_STORE_PASSWORD'),
            'total_amount' => Session::get('payable_amount') + Session::get('pay_charge'), 
            'currency' => 'BDT',
            'tran_id' => uniqid(),
            'success_url' => route('payment-addon-success'),
            'fail_url' => route('payment-addon-faild'),
            'cancel_url' => route('payment-addon-faild'),
            'cus_name' => 'Customer Name',
            'cus_email' => 'customer@example.com',
            'cus_add1' => 'Dhaka',
            'cus_phone' => '',
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
        ];

        // Make API request to SSLCOMMERZ
        $response = Http::asForm()->post(env('SSLCOMMERZ_API_DOMAIN') . '/gwprocess/v4/api.php', $post_data);

        $responseData = $response->json();

        if (isset($responseData['GatewayPageURL']) && $responseData['GatewayPageURL'] != "") {
            return redirect()->away($responseData['GatewayPageURL']);
        } else {
            return back()->with('error', 'Payment initialization failed');
        }
    }



    public function payment_addon_success($bankDetails = null)
    {
        $payable_amount = Session::get('payable_amount');
        $payable_with_charge = Session::get('payable_with_charge', 0);
        $payable_currency = Session::get('payable_currency');
        $gateway_name = Session::get('after_success_gateway');
        $transaction = Session::get('after_success_transaction');
        $paid_amount =  $this->calculate_payable_charge(Session::get('payable_amount'), getSessionCurrency())->payable_with_charge;
        $paymentDetails = Session::get('payment_details');
        $gateway_charge = Session::get('pay_charge');

        if (in_array($gateway_name, ['Razorpay', 'Stripe'])) {
            $allCurrencyCodes = BasicPaymentSupportedCurrenyListEnum::getStripeSupportedCurrencies();

            if (in_array(Str::upper($payable_currency), $allCurrencyCodes['non_zero_currency_codes'])) {
                $paid_amount = $paid_amount;
            } elseif (in_array(Str::upper($payable_currency), $allCurrencyCodes['three_digit_currency_codes'])) {
                $paid_amount = (int) rtrim(strval($paid_amount), '0');
            } else {
                $paid_amount = floatval($paid_amount / 100);
            }
        }

        $user = userAuth();

        $order = Order::create([
            'invoice_id' => Str::random(10),
            'buyer_id' => $user->id,
            'status' => 'completed',
            'has_coupon' => Session::has('coupon_code') ? 1 : 0,
            'coupon_code' => Session::get('coupon_code'),
            'coupon_discount_percent' => Session::get('offer_percentage'),
            'coupon_discount_amount' => Session::get('coupon_discount_amount'),
            'payment_method' => $gateway_name,
            'payment_status' => 'paid',
            'payable_amount' => $payable_amount,
            'gateway_charge' => $gateway_charge,
            'payable_with_charge' => $payable_with_charge,
            'paid_amount' => $paid_amount,
            'payable_currency' => $payable_currency,
            'conversion_rate' => Session::get('currency_rate', 1),
            'payment_details' => json_encode($paymentDetails),
            'transaction_id' => $transaction,
            'commission_rate' => Cache::get('setting')->commission_rate,
        ]);

        foreach (Cart::content() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'price' => $item->price,
                'course_id' => $item->id,
                'commission_rate' => Cache::get('setting')->commission_rate,
            ]);

            Enrollment::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'course_id' => $item->id,
                'has_access' => 1,
            ]);

            // insert instructor commission to his wallet
            $commissionAmount = $item->price * ($order->commission_rate / 100);
            $amountAfterCommission = $item->price - $commissionAmount;  
            $instructor = Course::find($item->id)->instructor;
            $instructor->increment('wallet_balance', $amountAfterCommission);
        }

        // send mail

        $this->handleMailSending([
            'email' => $user->email,
            'name' => $user->name,
            'order_id' => $order->invoice_id,
            'paid_amount' => $order->paid_amount. ' '.$order->payable_currency,
            'payment_method' => $order->payment_method
        ]);

        Session::forget([
            'after_success_url',
            'after_faild_url',
            'payable_amount',
            'gateway_charge',
            'after_success_gateway',
            'after_success_transaction',
            'subscription_plan_id',
            'payable_with_charge',
            'payable_currency',
            'subscription_plan_id',
            'paid_amount',
            'payment_details',
            'cart',
            'coupon_code',
            'offer_percentage',
            'coupon_discount_amount',
            'gateway_charge_in_usd'
        ]);

        $notification = trans('Payment Success.');
        $notification = ['messege' => $notification, 'alert-type' => 'success'];

        return redirect()->route('order-success')->with($notification);
    }

    public function payment_addon_faild()
    {
        

        
        Session::forget([
        'payable_amount',
        'payable_currency',
        'subscription_plan_id',
        'paid_amount',
        'payment_details',
        'cart',
        'coupon_code',
        'offer_percentage',
        'coupon_discount_amount',
        ]);



        $notification = trans('Payment faild, please try again');
        $notification = ['messege' => $notification, 'alert-type' => 'error'];

        return redirect()->route('order-fail');
    }

    function order_success() {
       return view('frontend.pages.order-success'); 
    }

    function order_fail() {
       return view('frontend.pages.order-fail'); 
    }

    function handleMailSending(array $mailData)
    {
        self::setMailConfig();

        // Get email template
        $template = EmailTemplate::where('name', 'order_completed')->firstOrFail();
        $mailData['subject'] = $template->subject;

        // Prepare email content
        $message = str_replace('{{name}}', $mailData['name'], $template->message);
        $message = str_replace('{{order_id}}', $mailData['order_id'], $message);
        $message = str_replace('{{paid_amount}}', $mailData['paid_amount'], $message);
        $message = str_replace('{{payment_method}}', $mailData['payment_method'], $message);

        if (self::isQueable()) {
            DefaultMailJob::dispatch($mailData['email'], $mailData, $message);
        } else {
            Mail::to($mailData['email'])->send(new DefaultMail($mailData, $message));
        }
    }
}
