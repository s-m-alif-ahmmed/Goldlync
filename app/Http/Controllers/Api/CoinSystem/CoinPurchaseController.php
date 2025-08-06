<?php

namespace App\Http\Controllers\Api\CoinSystem;

use App\Http\Controllers\Controller;
use App\Models\CoinPackage;
use App\Models\CoinPurchase;
use App\Models\Coupon;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\CoinPurchaseSuccessMail;
use Illuminate\Support\Facades\Session as LaravelSession;
use Illuminate\Support\Facades\Validator;
use Stripe\Checkout\Session as StripeSession;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\StripeClient;

class CoinPurchaseController extends Controller
{
    use ApiResponse;

    public function createPaymentIntent(Request $request)
    {
        try {
            // Set the Stripe secret key from .env
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $request->validate([
                'package_id' => 'nullable|string',
                'coin' => 'nullable|string',
                'dollar' => 'nullable|string',
                'payment_method_id' => 'required',
            ]);

            $price = 0;

            if ($request->package_id){
                $package = CoinPackage::where('id', $request->input('package_id'))->first();

                if (!$package) {
                    return $this->error('Package not found',500);
                }

                // Convert price to cents (Stripe requires an integer)
                $price = (int) ($package->dollar * 100);
            } else {
                $price = (int) ($request->dollar * 100);
            }

            // Create a Payment Intent
            $paymentIntent = PaymentIntent::create([
                'amount' => $price,
                'currency' => 'eur',
                'payment_method_types' => ['card'],
                'payment_method' => $request->input('payment_method_id'),
                'confirmation_method' => 'manual',
//                'confirmation_method' => 'automatic',
                'confirm' => false,
                'setup_future_usage' => 'off_session',
            ]);

            $paymentMethod = $paymentIntent->payment_method;

            // Return the required data
            return $this->ok([
                'message' => 'Payment intent created successfully!',
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'payment_method_id' => $paymentMethod,
            ], 200);

        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    public function purchaseCoin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coin' => 'nullable|string',
            'dollar' => 'nullable|string',
            'coupon_code' => 'nullable|string',
            'coupon_discount' => 'nullable|string',
            'package_id' => 'nullable|string',
            'type' => 'required|in:Package,Custom',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $coin = $request->input('coin');
        $dollar = $request->input('dollar');
        $couponCode = $request->input('coupon_code');
        $discount = $request->input('coupon_discount') ?? 0;
        $type = $request->input('type');

        // Get package ID and payment method from the request
        $paymentMethodId = $request->input('payment_method_id');
        if ($request->input('package_id')) {
            $packageId = $request->input('package_id');

            // Find the plan
            $package = CoinPackage::find($packageId);

            if (!$package) {
                return response()->json(['message' => 'Invalid package'], 400);
            }

            $coin = $package->coin;
            $dollar = $package->dollar;
        }

        DB::beginTransaction();
        try {
            $user = auth()->user();

            // Apply Promo Code if available
            if ($couponCode) {
                $code = Coupon::where('code', $couponCode)
                    ->where('status', 'Active')
                    ->first();

                if ($code) {
                    $now = now();
                    if (($code->start_at && $now->lt($code->start_at)) || ($code->end_at && $now->gt($code->end_at))) {
                        return $this->error("Invalid Promo code.", 400);
                    }

                    if ($code->min_amount && $dollar < $code->min_amount) {
                        return $this->error("Dollar does not meet promo code minimum amount.", 400);
                    }

                    $discountType = $code->type;

                    if ($discountType == 'Percentage') {
                        $discount = ($code->discount / 100) * $dollar;
                        if ($code->max_discount_amount && $discount > $code->max_discount_amount) {
                            $discount = $code->max_discount_amount;
                        }
                    } else if ($discountType == 'Fixed') {
                        $discount = $code->discount;
                        if ($code->max_discount_amount && $discount > $code->max_discount_amount) {
                            $discount = $code->max_discount_amount;
                        }
                    }
                }
            }

            $dollar = (int) $dollar;

            $total = $dollar - $discount;

            $total = round($total, 2);

            $orderNumber = rand(1000000, 9999999);

            $user_purchased = CoinPurchase::where('user_id', $user->id)->where('payment_status', 'Paid')->get();

            if ($user_purchased->count() > 1) {
                $bonus_coin = null;
            } else {
                $bonus_coin = $package->first_purchase_bonus_coin;
            }

            // Create Order
            $order = CoinPurchase::create([
                'user_id' => $user->id,
                'purchase_id' => 'ORD:' . $orderNumber,
                'coin_package_id' => $packageId ?? null,
                'type' => $type ?? null,
                'amount' => $dollar,
                'coin' => $coin,
                'total' => $total,
                'coupon_code' => $couponCode ?? null,
                'coupon_discount_amount' => $discount,
                'first_purchase_bonus_coin' => $bonus_coin,
                'stripe_payment_intent_id' => null,
                'payment_status' => 'Pending',
            ]);

            $totalInCents = (int) round($total * 100);

            LaravelSession::put('t-success', $order->id); // Store order ID in session

            $cancelURL = route('purchase.cancel');

            // Set the Stripe API key
            Stripe::setApiKey(config('services.stripe.secret'));

            $redirectUrl = route('order.success').'?token={CHECKOUT_SESSION_ID}';

            // Create a Stripe Checkout session
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'customer_email' => $order->user->email,
                'customer_creation' => 'always',
                'metadata' => [
                    'order_id' => $order->id,
                    'user_name' => $order->user->name,
                ],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Order Payment #' . $order->purchase_id,
                        ],
                        'unit_amount' => $totalInCents,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => $redirectUrl,
                'cancel_url' => $cancelURL,
            ]);

            DB::commit();

            $response = [
                'order_id' => $order->id,
                'session_url' => $session->url,
            ];

            return $this->success("Your order has been placed.", $response, 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage(), 500);
        }
    }

    public function checkoutSuccess(Request $request)
    {
        try {
            $stripe = new StripeClient(config('services.stripe.secret'));

            // saving the session
            $session = $stripe->checkout->sessions->retrieve($request->token);

            $customer = null;
            $email = null;
            $name = null;

            if (!empty($session->customer)) {
                $customer = $stripe->customers->retrieve($session->customer);
                $email = $customer->email ?? null;
                $name = $customer->name ?? null;
            }

            $email = $email ?? $session->customer_email ?? null;
            $name = $name ?? $session->metadata->user_name ?? null;

            // checking all is present
            if (!empty($session) && $session->payment_status == 'paid') {
                DB::beginTransaction();

                $orderId = $session->metadata->order_id;
                $order = CoinPurchase::find($orderId);

                $order->payment_status = 'Paid';
                $order->stripe_payment_intent_id = $session->payment_intent;
                $order->save();

                $coins = $order->coin;
                $amount = $order->amount;

                // send mail
                if ($email && $name) {
                    try {
                        Mail::to($email)->send(new CoinPurchaseSuccessMail($name, $coins, $amount));
                        \Log::info("Mail sent to: " . $email);
                    } catch (\Exception $e) {
                        \Log::error("Failed to send mail to {$email}: " . $e->getMessage());
                    }
                } else {
                    \Log::warning("Email or Name missing, mail not sent.");
                }

                DB::commit();

                return redirect(env('FRONTEND_URL') . '/constructor-profile/balance')
                    ->with('Order completed successfully.', $order, 200);

            } else {
                return $this->error("Transaction Fail...!", 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage(), 500);
        }
    }

    public function cancelPurchase()
    {
        return $this->ok("Transaction Cancelled...!", [], 200);
    }

    public function cancelOrder($orderId)
    {
        try {
            DB::beginTransaction();

            $user = auth()->user();

            $order = CoinPurchase::where('id', $orderId)
                ->where('user_id', $user->id)
                ->first();

            if (!$order) {
                return $this->error('Order not found.', 404);
            }

            if ($order->payment_status !== 'Paid') {
                return $this->error('Only paid orders can be refunded.', 400);
            }

            // Check if order is older than 24 hours
//            if ($order->created_at->diffInHours(now()) > 24) {
//                return $this->error('Order cannot be cancelled after 24 hours.', 400);
//            }

            $stripe = new StripeClient(config('services.stripe.secret'));

            // Assuming you have saved the stripe session/payment intent ID in the Order model
            if (!$order->stripe_payment_intent_id) {
                return $this->error('No payment intent found for refund.', 404);
            }

            // Process Refund
            $refund = $stripe->refunds->create([
                'payment_intent' => $order->stripe_payment_intent_id,
            ]);

            if ($refund->status !== 'succeeded') {
                return $this->error('Refund failed. Please try again.', 500);
            }

            // Update Order
//            $order->status = 'Cancelled';
            $order->payment_status = 'Refunded';
            $order->save();

            DB::commit();

            return $this->ok('Order cancelled and payment refunded successfully.', $order, 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage(), 500);
        }
    }

    public function userCoinCheck()
    {
        $user = auth()->user();

        $purchased = CoinPurchase::where('user_id', $user->id)->where('payment_status', 'Paid')->get();

        $purchasedCoins = $purchased->map(function ($item) {
            $main_coin = $item->coin;
            $bonus_coin = $item->first_purchase_bonus_coin ?? 0;

            return $main_coin + $bonus_coin;
        });

        $totalCoin = $purchasedCoins->sum();

        $order = Order::where('confirm_pro', $user->id)->where('payment_status', 'Paid')->sum('amount');

        $availableCoin = $totalCoin - $order;

        $total = [
            'total_coin' => $availableCoin,
        ];

        return $this->success("Now your total coin is $availableCoin.", $total, 200);

    }

}
