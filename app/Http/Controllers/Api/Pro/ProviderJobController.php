<?php

namespace App\Http\Controllers\Api\Pro;

use App\Http\Controllers\Controller;
use App\Mail\JobAcceptMail;
use App\Mail\JobCompleteMail;
use App\Mail\JobOpportunityMail;
use App\Mail\PurchaseJobMail;
use App\Mail\RequestReviewMail;
use App\Mail\MilestoneCelebrationMail;
use App\Models\CoinPurchase;
use App\Models\Order;
use App\Models\Questionnaire;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ProviderJobController extends Controller
{
    use ApiResponse;

    public function get_opportunity()
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        // Fetch orders where no pros are assigned
        $orders = Order::whereNull('first_pro')
            ->whereNull('second_pro')
            ->whereNull('third_pro')
            ->whereNull('confirm_pro')
            ->where('status', '!=', 'Cancel')

            ->select('id', 'questionnaires_id', 'first_pro', 'second_pro', 'third_pro', 'reviewed_at', 'payment_status', 'status', 'created_at')
            ->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,city,state,latitude,longitude,created_at',
                'questionnaire.serviceSubCategory:id,title',
            ])
            ->get();

        $orders->map(function ($order) use ($companyLat, $companyLng) {
            $order->created_time = $order->created_at->diffForHumans();

            $answer2 = optional($order->questionnaire->answer2)->first();

            if ($answer2 && $answer2->latitude && $answer2->longitude) {
                $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
            } else {
                $order->distance_km = null;
            }

            // Group answers by question_id and restructure them
            $groupedAnswers = [];

            foreach ($order->questionnaire->answers as $answer) {
                $qid = $answer->question_id;
                $qtitle = $answer->question->title ?? '';

                if (!isset($groupedAnswers[$qid])) {
                    $groupedAnswers[$qid] = [
                        'question_id' => $qid,
                        'question_title' => $qtitle,
                        'answers' => []
                    ];
                }

                if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                    $groupedAnswers[$qid]['answers'][] = $answer->answer;
                }
            }

            // Reset the answers collection with the required format
            $order->answers = array_values($groupedAnswers);

            // Remove the answers from questionnaire to match the required format
            unset($order->questionnaire->answers);

            return $order;
        });


        return $this->success('Fetched All Opportunity', $orders); // Fix: use $orders not $list
    }

    public function show($id)
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        $order = Order::find($id);

        $orderQuery = Order::where('id', $id)
            ->select('id', 'order_number', 'questionnaires_id', 'first_pro', 'second_pro', 'third_pro', 'reviewed_at', 'payment_status', 'status', 'created_at');

        if ($order->payment_status != 'Paid') {
            $orderQuery->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,details,city,state,created_at',
                'questionnaire.answerImages:id,questionnaire_id,photo',
                'questionnaire.serviceSubCategory:id,title,category_id',
                'questionnaire.serviceSubCategory.category:id,title',
            ]);
        } else {
            $orderQuery->with([
                'questionnaire',
                'questionnaire.user',
                'questionnaire.answers',
                'questionnaire.answers.question',
                'questionnaire.answer2',
                'questionnaire.answerImages',
                'questionnaire.serviceSubCategory',
                'questionnaire.serviceSubCategory.category',
            ]);
        }

        $order = $orderQuery->first();


        if (!$order) {
            return $this->error('Opportunity not found', 404);
        }

        // Add human-readable created time
        $order->created_time = $order->created_at->diffForHumans();

        // Handle answer2 (could be a collection, get the first item)
        $answer2 = optional($order->questionnaire->answer2)->first();

        if ($answer2 && $answer2->latitude && $answer2->longitude) {
            $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
        } else {
            $order->distance_km = null;
        }

        // Group answers by question_id and restructure them
        $groupedAnswers = [];

        foreach ($order->questionnaire->answers as $answer) {
            $qid = $answer->question_id;
            $qtitle = $answer->question->title ?? '';

            if (!isset($groupedAnswers[$qid])) {
                $groupedAnswers[$qid] = [
                    'question_id' => $qid,
                    'question_title' => $qtitle,
                    'answers' => []
                ];
            }

            if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                $groupedAnswers[$qid]['answers'][] = $answer->answer;
            }
        }

        // Reset the answers collection with the required format
        $order->answers = array_values($groupedAnswers);

        // Remove the answers from questionnaire to match the required format
        unset($order->questionnaire->answers);

        return $this->success('Fetched All Opportunity', $order);
    }


    public function get_leads()
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        $userId = $user->id;

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        // Get orders where the user is listed as any of the pros
        $orders = Order::where(function ($query) use ($userId) {
            $query->where('first_pro', $userId)
                ->orWhere('second_pro', $userId)
                ->orWhere('third_pro', $userId);
        })
            ->whereNull('confirm_pro')
            ->where('status', '!=', 'Cancel')
            ->select('id', 'questionnaires_id', 'first_pro', 'second_pro', 'third_pro', 'reviewed_at', 'payment_status', 'status', 'created_at')
            ->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,city,state,created_at',
                'questionnaire.serviceSubCategory:id,title',
            ])
            ->get()
            ->map(function ($order) {
                $order->created_time = $order->created_at->diffForHumans();
                return $order;
            });

        // Add created_time and distance
        $orders->map(function ($order) use ($companyLat, $companyLng) {
            $order->created_time = $order->created_at->diffForHumans();

            // Fix: answer2 might be a collection
            $answer2 = optional($order->questionnaire->answer2)->first();

            if ($answer2 && $answer2->latitude && $answer2->longitude) {
                $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
            } else {
                $order->distance_km = null;
            }

            // Group answers by question_id and restructure them
            $groupedAnswers = [];

            foreach ($order->questionnaire->answers as $answer) {
                $qid = $answer->question_id;
                $qtitle = $answer->question->title ?? '';

                if (!isset($groupedAnswers[$qid])) {
                    $groupedAnswers[$qid] = [
                        'question_id' => $qid,
                        'question_title' => $qtitle,
                        'answers' => []
                    ];
                }

                if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                    $groupedAnswers[$qid]['answers'][] = $answer->answer;
                }
            }

            // Reset the answers collection with the required format
            $order->answers = array_values($groupedAnswers);

            // Remove the answers from questionnaire to match the required format
            unset($order->questionnaire->answers);

            return $order;
        });

        return $this->success('Fetched All Leads', $orders);
    }

    public function assignedJob()
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        $userId = $user->id;

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        // Get orders where the user is listed as any of the pros
        $orders = Order::where('confirm_pro', $userId)
            ->select('id', 'questionnaires_id', 'confirm_pro', 'reviewed_at', 'payment_status', 'status', 'created_at')
            ->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,city,state,created_at',
                'questionnaire.serviceSubCategory:id,title',
            ])
            ->get()
            ->map(function ($order) {
                $order->created_time = $order->created_at->diffForHumans();
                return $order;
            });

        // Add created_time and distance
        $orders->map(function ($order) use ($companyLat, $companyLng) {
            $order->created_time = $order->created_at->diffForHumans();

            // Fix: answer2 might be a collection
            $answer2 = optional($order->questionnaire->answer2)->first();

            if ($answer2 && $answer2->latitude && $answer2->longitude) {
                $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
            } else {
                $order->distance_km = null;
            }

            // Group answers by question_id and restructure them
            $groupedAnswers = [];

            foreach ($order->questionnaire->answers as $answer) {
                $qid = $answer->question_id;
                $qtitle = $answer->question->title ?? '';

                if (!isset($groupedAnswers[$qid])) {
                    $groupedAnswers[$qid] = [
                        'question_id' => $qid,
                        'question_title' => $qtitle,
                        'answers' => []
                    ];
                }

                if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                    $groupedAnswers[$qid]['answers'][] = $answer->answer;
                }
            }

            // Reset the answers collection with the required format
            $order->answers = array_values($groupedAnswers);

            // Remove the answers from questionnaire to match the required format
            unset($order->questionnaire->answers);

            return $order;
        });

        return $this->success('Fetched All Leads', $orders);
    }

    public function purchaseJob($orderId)
    {
        $user = Auth::user();

        $order = Order::find($orderId);

        if (!$order) {
            return $this->ok('Order not found', 404);
        }

        $orderCoin = $order->questionnaire->answer2->amount;

        $orderCoin = (int) $orderCoin;

        $purchased = CoinPurchase::where('user_id', $user->id)->where('payment_status', 'Paid')->get();

        $purchasedCoins = $purchased->map(function ($item) {
            $main_coin = $item->coin;
            $bonus_coin = $item->first_purchase_bonus_coin ?? 0;

            return $main_coin + $bonus_coin;
        });

        $totalCoin = $purchasedCoins->sum();

        $coinOrder = Order::where('confirm_pro', $user->id)->where('payment_status', 'Paid')->sum('amount');

        $availableCoin = $totalCoin - $coinOrder;

        if ($availableCoin <= $orderCoin) {
            return $this->ok('Insufficient Coin.', 442);
        }

        if ($order->confirm_pro === $user->id) {
            return $this->ok('You already purchased this job.', 409);
        }

        if (!$order->confirm_pro == null) {
            return $this->ok('Job already purchased by another pro.', 409);
        }

        $order->confirm_pro = $user->id;
        $order->payment_status = 'Paid';
        $order->status = 'Pending';
        $order->save();

        $jobPlacer = $order->questionnaire->user->email;

        Mail::to($user->email)->send(new PurchaseJobMail($order));
        \Log::warning("Mail sent to 1: " . $user->email);
        Mail::to($jobPlacer)->send(new JobAcceptMail($order));
        \Log::warning("Mail sent to 2: " . $jobPlacer);

        return $this->ok('Order successfully purchased.', 200);
    }

    public function jobStatus($orderId)
    {
        $order = Order::find($orderId);
        $user = Auth::user();

        $questionnaire = Questionnaire::find($order->questionnaires_id);
        $questionnaire->status = 'complete';
        $questionnaire->save();

        if (!$order) {
            return $this->ok('Order not found', 404);
        }

        if ($order->status === 'Completed') {
            return $this->ok('Job already completed', 404);
        }

        $order->status = 'Completed';
        $order->save();

        // 100 job complete milestone
        $completedJobCount = Order::where('confirm_pro', $user->id)
        ->where('payment_status', 'Paid')
        ->where('status', 'Completed')
        ->count();


        if ($completedJobCount === 100 && !$user->milestone_sent_at) {

             // Send Milestone Email
            try {
                Mail::to($user->email)->send(new MilestoneCelebrationMail($user));
                \Log::info("100th job mail sent to: " . $user->email);
            } catch (\Throwable $e) {
                \Log::error('Milestone mail error: ' . $e->getMessage());
            }

            // Add 500 coins to coin_purchases
            CoinPurchase::create([
                'user_id' => $user->id,
                'stripe_payment_intent_id' => 'Reward for completing 100 jobs',
                'coin' => 500,
                'payment_status' => 'Paid',
            ]);

            // Update milestone_sent_at to prevent future duplication
            $user->update([
                'milestone_sent_at' => now(),
            ]);

            \Log::info("500 LynCoins added to user ID: " . $user->id);
        }

        $jobPlacer = $order->questionnaire->user->email;
        Mail::to($jobPlacer)->send(new JobCompleteMail($order));
        \Log::warning("Mail sent to: " . $jobPlacer);

        return $this->ok('Order completed successfully.', 200);
    }

    public function purchasedJobPending()
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        $userId = $user->id;

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        // Get orders where the user is listed as any of the pros
        $orders = Order::where('confirm_pro', $userId)
            ->where('payment_status', 'Paid')
            ->where('status', 'Pending')
            ->select('id', 'questionnaires_id', 'confirm_pro', 'reviewed_at', 'payment_status', 'status','is_refunded', 'created_at')
            ->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,city,state,created_at',
                'questionnaire.serviceSubCategory:id,title',
            ])
            ->get()
            ->map(function ($order) {
                $order->created_time = $order->created_at->diffForHumans();
                return $order;
            });

        // Add created_time and distance
        $orders->map(function ($order) use ($companyLat, $companyLng) {
            $order->created_time = $order->created_at->diffForHumans();

            // Fix: answer2 might be a collection
            $answer2 = optional($order->questionnaire->answer2)->first();

            if ($answer2 && $answer2->latitude && $answer2->longitude) {
                $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
            } else {
                $order->distance_km = null;
            }

            // Group answers by question_id and restructure them
            $groupedAnswers = [];

            foreach ($order->questionnaire->answers as $answer) {
                $qid = $answer->question_id;
                $qtitle = $answer->question->title ?? '';

                if (!isset($groupedAnswers[$qid])) {
                    $groupedAnswers[$qid] = [
                        'question_id' => $qid,
                        'question_title' => $qtitle,
                        'answers' => []
                    ];
                }

                if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                    $groupedAnswers[$qid]['answers'][] = $answer->answer;
                }
            }

            // Reset the answers collection with the required format
            $order->answers = array_values($groupedAnswers);

            // Remove the answers from questionnaire to match the required format
            unset($order->questionnaire->answers);

            return $order;
        });

        return $this->success('Fetched All Leads', $orders);
    }

    public function purchasedJobCompleted()
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        $userId = $user->id;

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        // Get orders where the user is listed as any of the pros
        $orders = Order::where('confirm_pro', $userId)
            ->where('payment_status', 'Paid')
            ->where('status', 'Completed')
            ->select('id', 'questionnaires_id', 'confirm_pro', 'reviewed_at', 'payment_status', 'status', 'created_at')
            ->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,city,state,created_at',
                'questionnaire.serviceSubCategory:id,title',
            ])
            ->get()
            ->map(function ($order) {
                $order->created_time = $order->created_at->diffForHumans();
                return $order;
            });

        // Add created_time and distance
        $orders->map(function ($order) use ($companyLat, $companyLng) {
            $order->created_time = $order->created_at->diffForHumans();

            // Fix: answer2 might be a collection
            $answer2 = optional($order->questionnaire->answer2)->first();

            if ($answer2 && $answer2->latitude && $answer2->longitude) {
                $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
            } else {
                $order->distance_km = null;
            }

            // Group answers by question_id and restructure them
            $groupedAnswers = [];

            foreach ($order->questionnaire->answers as $answer) {
                $qid = $answer->question_id;
                $qtitle = $answer->question->title ?? '';

                if (!isset($groupedAnswers[$qid])) {
                    $groupedAnswers[$qid] = [
                        'question_id' => $qid,
                        'question_title' => $qtitle,
                        'answers' => []
                    ];
                }

                if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                    $groupedAnswers[$qid]['answers'][] = $answer->answer;
                }
            }

            // Reset the answers collection with the required format
            $order->answers = array_values($groupedAnswers);

            // Remove the answers from questionnaire to match the required format
            unset($order->questionnaire->answers);

            return $order;
        });

        return $this->success('Fetched All Leads', $orders);
    }

    public function purchasedJobCancelled()
    {
        $user = Auth::user();

        if ($user->role !== 'pro') {
            return $this->error('Unauthorized, Please login with pro credentials.', 401);
        }

        $userId = $user->id;

        // Load company latitude & longitude
        $company = $user->load('companyInformation:id,user_id,latitude,longitude');

        if (!$company->companyInformation || !$company->companyInformation->latitude || !$company->companyInformation->longitude) {
            return $this->error('Company location not found');
        }

        $companyLat = $company->companyInformation->latitude;
        $companyLng = $company->companyInformation->longitude;

        // Get orders where the user is listed as any of the pros
        $orders = Order::where('confirm_pro', $userId)
            ->where('payment_status', 'Paid')
            ->where('status', 'Cancel')
            ->select('id', 'questionnaires_id', 'confirm_pro', 'reviewed_at', 'payment_status', 'status', 'created_at')
            ->with([
                'questionnaire:id,user_id,service_sub_category_id,status',
                'questionnaire.user:id,name,photo',
                'questionnaire.answers:id,questionnaire_id,question_id,answer',
                'questionnaire.answers.question:id,service_sub_category_id,title,type',
                'questionnaire.answer2:id,questionnaire_id,budget,city,state,created_at',
                'questionnaire.serviceSubCategory:id,title',
            ])
            ->get()
            ->map(function ($order) {
                $order->created_time = $order->created_at->diffForHumans();
                return $order;
            });

        // Add created_time and distance
        $orders->map(function ($order) use ($companyLat, $companyLng) {
            $order->created_time = $order->created_at->diffForHumans();

            // Fix: answer2 might be a collection
            $answer2 = optional($order->questionnaire->answer2)->first();

            if ($answer2 && $answer2->latitude && $answer2->longitude) {
                $order->distance_km = $this->calculateDistance($companyLat, $companyLng, $answer2->latitude, $answer2->longitude);
            } else {
                $order->distance_km = null;
            }

            // Group answers by question_id and restructure them
            $groupedAnswers = [];

            foreach ($order->questionnaire->answers as $answer) {
                $qid = $answer->question_id;
                $qtitle = $answer->question->title ?? '';

                if (!isset($groupedAnswers[$qid])) {
                    $groupedAnswers[$qid] = [
                        'question_id' => $qid,
                        'question_title' => $qtitle,
                        'answers' => []
                    ];
                }

                if (!in_array($answer->answer, $groupedAnswers[$qid]['answers'])) {
                    $groupedAnswers[$qid]['answers'][] = $answer->answer;
                }
            }

            // Reset the answers collection with the required format
            $order->answers = array_values($groupedAnswers);

            // Remove the answers from questionnaire to match the required format
            unset($order->questionnaire->answers);

            return $order;
        });

        return $this->success('Fetched All Leads', $orders);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius in kilometers

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return round($earthRadius * $angle, 2); // Distance in KM (rounded to 2 decimal places)
    }


    // refund request job 
    public function refundRequestJob(Request $request, $orderId)
    {
        $order = Order::find($orderId);
        $user = Auth::user();

        if (!$order) {
            return $this->ok('Order not found', 404);
        }

        if ($order->status === 'Completed') {
            return $this->ok('Job already completed', 404);
        }

        $order->is_refunded = true;
        $order->note = $request->note;
        $order->save();

        return $this->ok('Refund Request Send successfully.', 200);
    }
}
