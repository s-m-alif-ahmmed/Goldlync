<?php

namespace App\Http\Controllers\Api\Order;

use App\Mail\PurchaseJobMail;
use App\Mail\LeadsMail;
use App\Mail\FirstTimeLeadMail;
use App\Mail\JobOpportunityMail;
use App\Mail\JobPostingConfirmationMail;
use App\Models\Order;
use App\Models\Answer_2;
use App\Models\Questionnaire;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\CompanyInformation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    use ApiResponse;
    public function available_provider_in_radius(Request $request)
    {
        $serviceName = $request->input('service_name');
        $latitude = $request->input('latitude');
        $longitude =  $request->input('longitude');

        if (!$latitude || !$longitude) {
            return $this->error('User location not found', 404);
        }

        $earthRadius = 6371; // Earth radius in km

        // Fetch matching providers within the given radius and service name
        $pros = CompanyInformation::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('status', 'Active')
            ->whereHas('services', function ($query) use ($serviceName) {
                $query->where('name', $serviceName);
            })
            ->whereRaw("CAST(service_radius AS DECIMAL(10,2)) > 0")
            ->select('company_information.id', 'company_information.name', 'company_information.user_id', 'company_information.logo', 'company_information.insurance_number', 'company_information.license_number')
            ->selectRaw("CAST(service_radius AS DECIMAL(10,2)) AS service_radius")
            ->selectRaw(
                "ROUND(
                    ? * acos(
                        cos(radians(?)) * cos(radians(latitude)) *
                        cos(radians(longitude) - radians(?)) +
                        sin(radians(?)) * sin(radians(latitude))
                    ), 2
                ) AS distance",
                [$earthRadius, $latitude, $longitude, $latitude]
            )
            ->havingRaw("distance <= service_radius")
            ->orderBy("distance")
            ->with(['services' => function($query) use ($serviceName) {
                $query->where('name', $serviceName)->select('id', 'company_information_id', 'name');
            }])
            ->with('languages','user:id,name','user.opportunityOrders.reviews')
            ->get();

        // Add service_name to each provider in the collection
        $pros->each(function ($pro) {
            $pro->service_name = $pro->services->first() ? $pro->services->first()->name : null;
            unset($pro->services);

            //reviews
            $user = $pro->user;

            $allReviews = $user->opportunityOrders->flatMap->reviews;

            $reviewCount = $allReviews->count();
            $averageRating = $reviewCount > 0 ? round($allReviews->avg('star'), 2) : 0;

            $pro->total_reviews = $reviewCount;
            $pro->average_rating = $averageRating;
        });

        return $pros->isEmpty()
            ? $this->success('No providers found for this service in your area', [])
            : $this->success('Providers found successfully', $pros);
    }

    public function proDetails($id)
    {
        $company = CompanyInformation::find($id);

        if (!$company) {
            return $this->error('Provider not found', 404);
        }

        $company->load('attributes','languages', 'services','user.opportunityOrders.reviews','user.portfolios','businessHours','faqs');

        $user = $company->user;

        $reviews = $user->opportunityOrders
            ->pluck('reviews')
            ->filter()
            ->values();

        $totalReviews = $reviews->count();
        $averageRating = $reviews->avg('star');

        $reviewDetails = $reviews->map(function ($review) {
            return [
                'rating' => $review->star,
                'review' => $review->review,
                'user_name' => $review->user->name ?? null,
                'user_photo' => $review->user->photo ?? null,
                'subcategory_name' => $review->sub_categories->title ?? null,
            ];
        });

        $company->total_reviews = $totalReviews;
        $company->average_rating = round($averageRating, 2);
        $company->review_summaries = $reviewDetails;

        return $this->success('Provider Details', $company);

    }

    public function assign_order(Request $request)
    {
        $request->validate([
            'questionnaires_id' => 'required|integer|exists:questionnaires,id',
            'first_pro' => 'nullable|integer|exists:users,id',
            'second_pro' => 'nullable|integer|exists:users,id',
            'third_pro' => 'nullable|integer|exists:users,id',
            'confirm_pro' => 'nullable|integer|exists:users,id',
            'payment_status' => 'nullable|string|in:Unpaid,Refunded,Paid',
            'status' => 'nullable|string|in:Pending,Completed,Cancel',
        ]);

        $order_id = strtoupper(uniqid(Str::random(4)));

        $questionnaire = Questionnaire::find($request->input('questionnaires_id'));

        $budget = $questionnaire->answer2->budget;
        $desc = $questionnaire->answer2->details;
        $coin = $questionnaire->answer2->amount;
        $type = $questionnaire->answer2->type;
        $city = $questionnaire->answer2->city;
        $zipcode = $questionnaire->answer2->zip_code;
        $state = $questionnaire->answer2->state;

        $customer = $questionnaire->user;

        $assign_order_to_pro = Order::create([
            'questionnaires_id' => $request->questionnaires_id,
            'order_number' => $order_id,
            'first_pro' => $request->first_pro ?? null,
            'second_pro' => $request->second_pro ?? null,
            'third_pro' => $request->third_pro ?? null,
            'confirm_pro' => $request->confirm_pro ?? null,
            'budget' => $budget ?? null,
            'amount' => $coin ?? null,
            'type' => $type ?? 'Dollar',
            'payment_status' => $request->payment_status ?? 'Unpaid',
            'status' => $request->status ?? 'Pending',
        ]);

        // Determine which providers to notify
        $proIds = array_filter([
            $assign_order_to_pro->first_pro,
            $assign_order_to_pro->second_pro,
            $assign_order_to_pro->third_pro,
        ]);

        $pros = collect(); // Default empty collection

        $isGeneralMail = false; // Flag to identify mail type

        if (empty($proIds)) {
            $pros = User::where('role', 'pro')
            ->where(function ($query) use ($city, $zipcode, $state) {
                $query->where('address', 'like', '%' . $city . '%')
                    ->orWhere('address', 'like', '%' . $zipcode . '%')
                    ->orWhere('address', 'like', '%' . $state . '%');
            })
            ->get();
            $isGeneralMail = true; // So we can send New Job Opportunity mail
        } else {
            // Specific pros assigned — handle per user
            $pros = User::whereIn('id', $proIds)->get();
        }

        // Send emails to pro
        foreach ($pros as $pro) {
            try {
                if ($isGeneralMail) {
                    Mail::to($pro->email)->send(new JobOpportunityMail($pro, $city));
                    \Log::info("Sent New Job Opportunity mail to: " . $pro->email);
                } else{

                    $hasPreviousOrder = Order::where(function ($query) use ($pro) {
                    $query->where('first_pro', $pro->id)
                        ->orWhere('second_pro', $pro->id)
                        ->orWhere('third_pro', $pro->id);
                    })->exists(); // just check if any order exists

                    if ($hasPreviousOrder) {
                        Mail::to($pro->email)->send(new LeadsMail($assign_order_to_pro));
                        \Log::info("Sent existing lead mail to: " . $pro->email);
                    } else {
                        Mail::to($pro->email)->send(new FirstTimeLeadMail($pro));
                        \Log::info("Sent first-time lead mail to: " . $pro->email);
                    }
                } 
            } catch (\Exception $e) {
                \Log::warning("Failed to send mail to {$pro->email}: " . $e->getMessage());
                continue;
            }
        }

        // Send emails to customer
        try {
            Mail::to($customer->email)->send(new JobPostingConfirmationMail($customer, $desc, $budget));
            \Log::info("Mail sent to: " . $customer->email);
        } catch (\Exception $e) {
            \Log::error("Failed to send mail to {$customer->email}: " . $e->getMessage());
        }

        return $this->success('Assign to the Provider Successfully', $assign_order_to_pro);
    }

}
