<?php

namespace App\Http\Controllers\Api\User;

use Exception;
use App\Models\User;
use App\Models\Service;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\ServiceCategory;
use App\Models\CompanyInformation;
use App\Models\ServiceSubCategory;
use App\Http\Controllers\Controller;

class JobController extends Controller
{
    use ApiResponse;
    public function index()
    {
        try {
            $questionnaires = Questionnaire::with([
                'user',
                'answers.question',
                'answer2',
                'answerImages'
            ])->get();

            $data = [];

            foreach ($questionnaires as $questionnaire) {
                // Initialize a temporary array to hold the grouped answers for this questionnaire
                $groupedAnswers = [];

                // Group answers by question ID
                foreach ($questionnaire->answers as $answer) {
                    $questionId = $answer->question->id ?? $answer->question_id;

                    if (!isset($groupedAnswers[$questionId])) {
                        $groupedAnswers[$questionId] = [
                            'question_id' => $questionId,
                            'question_title' => $answer->question->title ?? null,
                            'answers' => []
                        ];
                    }

                    // Add the answer to the respective question's answer array
                    $groupedAnswers[$questionId]['answers'][] = $answer->answer;
                }
                $sub_category_name = ServiceSubCategory::where('id', $questionnaire->service_sub_category_id)->first();
                $category_name = ServiceCategory::where('id', $sub_category_name->category_id)->first();
                // For each questionnaire, create a separate entry with grouped answers
                $data[] = [
                    'id' => $questionnaire->id, // Unique questionnaire ID
                    'user' => $questionnaire->user,
                    'service_sub_category_id' => $questionnaire->service_sub_category_id,
                    'service_sub_category_name' => $sub_category_name->title,
                    'service_category_name' => $category_name->title,
                    'created_at' => $questionnaire->created_at->diffForHumans(),
                    'answers' => array_values($groupedAnswers), // Grouped answers by question ID
                    'answer2' => $questionnaire->answer2 ? [
                        'id' => $questionnaire->answer2->id,
                        'questionnaire_id' => $questionnaire->answer2->questionnaire_id,
                        'budget' => $questionnaire->answer2->budget,
                        'details' => $questionnaire->answer2->details,
                        'typeofjob' => $questionnaire->answer2->typeofjob,
                        'house_no' => $questionnaire->answer2->house_no,
                        'state' => $questionnaire->answer2->state,
                        'zip_code' => $questionnaire->answer2->zip_code,
                        'city' => $questionnaire->answer2->city,
                        'phone_no_1' => $questionnaire->answer2->phone_no_1,
                        'phone_no_2' => $questionnaire->answer2->phone_no_2,
                        'created_at' => $questionnaire->answer2->created_at->diffForHumans(),
                        'updated_at' => $questionnaire->answer2->updated_at->diffForHumans(),
                    ] : null,
                    'answer_images' => $questionnaire->answerImages
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Fetched All Jobs Successfully',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            return $this->error('Something went wrong', $e->getMessage());
        }
    }

    public function related_worker($category)
    {
        try {
            $users = User::whereHas('companyInformation.services', function ($query) use ($category) {
                $query->where('name', $category)
                    ->whereNotNull('company_information_id');
            })->get();

            return $this->success('Fetched All Pro Users Successfully', $users);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function job_details($id)
    {
        try {
            $details = Questionnaire::with([
                'user',
                'answers.question',
                'answer2',
                'answerImages'
            ])->findOrFail($id);

            if (!$details) {
                return $this->error('Details Not Found');
            }

            return $this->success(
                'Details Feteched Successfully',
                [
                    'Order_Id' => $details->order_id,
                    'Category' => $details->serviceSubCategory->category->title,
                    'Sub_Cateogry' => $details->serviceSubCategory->title,
                    'Order_Details' => $details
                ]
            );
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function services($id)
    {
        try {
            $service = CompanyInformation::where('user_id', $id)
                ->whereHas('user', function ($query) {
                    $query->where('role', 'pro');
                })
                ->with(['user', 'services'])
                ->get();
            $services = $service->flatMap(function ($info) {
                return $info->services;
            });
            return $this->success('Service Feteched Successfully', $services->values());
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function service_update(Request $request)
    {

        try {
            $request->validate([
                'service_type' => 'nullable|array',
                'service_type.*' => 'nullable|string',
            ]);

            $user_id = auth()->id();

            // Get the user's company info
            $companyInformation = CompanyInformation::where('user_id', $user_id)->first();

            if (!$companyInformation) {
                return $this->error('Company information not found for the user.');
            }

            $services = [];

            foreach ($request->service_type as $service) {
                if ($service) {
                    $services[] = Service::create([
                        'company_information_id' => $companyInformation->id,
                        'name' => $service,
                        'status' => 'Active',
                    ]);
                }
            }

            // Return all updated services of that user
            $updatedServices = Service::where('company_information_id', $companyInformation->id)->get();

            return $this->success('Services updated successfully', $updatedServices);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function profile_destroy($id)
    {
        try {
            $user = User::find($id);
            $user->delete();

            return response()->json([
                'status' => true,
                'message' => 'Profile Delete Successfully',
            ], 200);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }
}
