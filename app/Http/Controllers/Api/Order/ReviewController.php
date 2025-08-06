<?php

namespace App\Http\Controllers\Api\Order;

use App\Http\Controllers\Controller;
use App\Mail\RequestReviewMail;
use App\Models\Order;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReviewController extends Controller
{
    use ApiResponse;

    public function requestReview($orderId)
    {
        $order = Order::find($orderId);

        if (!$order) {
            return $this->ok('Order not found', 404);
        }

        if ($order->status !== 'Completed') {
            return $this->ok('Job is not completed yet.', 404);
        }

        if ($order->reviewed_at === 'request_sent') {
            return $this->ok('Review request already send', 404);
        }

        if ($order->reviewed_at === 'reviewed') {
            return $this->ok('Review already completed', 404);
        }

        $order->reviewed_at = 'request_sent';
        $order->save();

        $jobPlacer = $order->questionnaire->user->email;

        Mail::to($jobPlacer)->send(new RequestReviewMail($order));
        \Log::warning("Mail sent to: " . $jobPlacer);

        return $this->ok('Review request sent successfully.', 200);
    }

    public function reviewStore(Request $request, $orderId)
    {
        $request->validate([
            'star' => 'required|in:1,2,3,4,5',
            'review' => 'required|string',
        ]);

        $user = auth()->user();

        if (!$user || $user->role === 'pro') {
            return $this->error('You are not allowed to review this job.', 403);
        }

        $order = Order::find($orderId);

        if (!$order) {
            return $this->ok('Order not found', 404);
        }

        if ($order->status !== 'Completed') {
            return $this->ok('Job is not completed yet.', 404);
        }

        if ($order->reviewed_at === 'reviewed') {
            return $this->ok('Review already completed', 404);
        }

        $service_sub_category_id = $order->questionnaire->service_sub_category_id;

        $review = new Review();
        $review->user_id = $user->id;
        $review->order_id = $order->id;
        $review->service_sub_category_id = $service_sub_category_id;
        $review->star = $request->input('star');
        $review->review = $request->input('review');
        $review->save();

        $order->reviewed_at = 'reviewed';
        $order->save();

        return $this->success('Review submit successfully.', $review, 200);
    }

    public function pro_review()
    {
        $user = auth()->user();

        $orders = Order::where('confirm_pro', $user->id)
            ->whereHas('review')
            ->with('review')
            ->get();

        $averageStar = $orders->pluck('review.star')->avg() ?? 0;

        $reviews = $orders->map(function ($order) {
            return [
                'order_number' => $order->order_number ?? 'n/a',
                'review' => $order->review->review ?? 'n/a',
                'star' => $order->review->star ?? 'n/a',
                'user_name' => $order->questionnaire->user->name ?? 'n/a',
                'image' => $order->questionnaire->user->photo
                    ? asset($order->questionnaire->user->photo)
                    : 'n/a',
            ];
        });

        return $this->success('Reviews fetched successfully', [
            'average_star' => round($averageStar, 2),
            'reviews' => $reviews,
        ]);
    }
}
