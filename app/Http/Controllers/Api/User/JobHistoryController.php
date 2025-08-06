<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Traits\ApiResponse;

class JobHistoryController extends Controller
{
    use ApiResponse;

    public function complete_job()
    {
        $userId = auth()->id();

        $complete_list = Order::where('status', 'Completed')
            ->whereHas('questionnaire', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with([
                'review',
                'questionnaire.serviceSubCategory.category',
                'questionnaire.answer2'
            ])
            ->get();


        // Transform data to minimal structure
        $data = $complete_list->map(function ($order) {
            return [
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'amount' => $order->amount,
                    'created_at' => $order->created_at->diffForHumans(),
                ],
                'review' => [
                    'star' => optional($order->review)->star,
                    'review' => optional($order->review)->review,
                ],
                'questionnaire' => [
                    'sub_category' => optional($order->questionnaire->serviceSubCategory)->title,
                    'category' => optional($order->questionnaire->serviceSubCategory->category)->title,
                    'location' => [
                        'state' => optional($order->questionnaire->answer2)->state,
                        'city' => optional($order->questionnaire->answer2)->city,
                    ]
                ]
            ];
        });

        return $this->success('Completed Jobs Fetched Successfully', $data);
    }


    public function pending_job()
    {
        $userId = auth()->id();

        $pending_list = Order::where('status', 'Pending')
            ->whereHas('questionnaire', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with([
                'review',
                'questionnaire.serviceSubCategory.category',
                'questionnaire.answer2'
            ])
            ->get();

        $data = $pending_list->map(function ($order) {
            return [
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'amount' => $order->amount,
                    'created_at' => $order->created_at->diffForHumans(),
                ],
                'review' => [
                    'star' => optional($order->review)->star,
                    'review' => optional($order->review)->review,
                ],
                'questionnaire' => [
                    'sub_category' => optional($order->questionnaire->serviceSubCategory)->title,
                    'category' => optional($order->questionnaire->serviceSubCategory->category)->title,
                    'location' => [
                        'state' => optional($order->questionnaire->answer2)->state,
                        'city' => optional($order->questionnaire->answer2)->city,
                    ]
                ]
            ];
        });

        return $this->success('Pending Jobs Fetched Successfully', $data);
    }


    public function cancel_job()
    {
        $userId = auth()->id();

        $cancel_list = Order::where('status', 'Cancel')
            ->whereHas('questionnaire', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with([
                'review',
                'questionnaire.serviceSubCategory.category',
                'questionnaire.answer2'
            ])
            ->get();

        $data = $cancel_list->map(function ($order) {
            return [
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'amount' => $order->amount,
                    'created_at' => $order->created_at->diffForHumans(),
                ],
                'review' => [
                    'star' => optional($order->review)->star,
                    'review' => optional($order->review)->review,
                ],
                'questionnaire' => [
                    'sub_category' => optional($order->questionnaire->serviceSubCategory)->title,
                    'category' => optional($order->questionnaire->serviceSubCategory->category)->title,
                    'location' => [
                        'state' => optional($order->questionnaire->answer2)->state,
                        'city' => optional($order->questionnaire->answer2)->city,
                    ]
                ]
            ];
        });

        return $this->success('Canceled Jobs Fetched Successfully', $data);
    }
    public function cancel_order($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->status = 'Cancel';
            $order->save();

            return $this->success('Jobs canceled successfully.', $order);
        } catch (\Exception $e) {
            return $this->error('Failed to cancel Jobs.', 500);
        }
    }
}
