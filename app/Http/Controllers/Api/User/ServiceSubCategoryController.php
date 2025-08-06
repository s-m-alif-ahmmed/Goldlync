<?php

namespace App\Http\Controllers\Api\User;

use Exception;
use App\Models\Answer;
use App\Helpers\Helper;

use App\Models\Answer_2;
use App\Models\Question;
use App\Models\AnswerImage;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;

use App\Http\Controllers\Controller;

class ServiceSubCategoryController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $sub_categories = ServiceSubCategory::with([
                'category:id,title,description,slug,thumbnail',
                'questions.options'
            ])->get();

            return $this->success('Data retrieved successfully', $sub_categories);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function answer_store(Request $request)
    {

        try {
            $request->validate([
                'answers' => 'required|array',
                'answers.*.question_id' => 'required|exists:questions,id',
                'answers.*.answer' => 'nullable',
                'budget' => 'required|string',
                'amount' => 'required|string',
                'type' => 'required|string',
                'photo' => 'nullable|array',
                'photo.*' => 'nullable|file|mimes:jpeg,jpg,png|max:5120',
                'details' => 'required|string',
                'typeofjob' => 'nullable|string',
                'house_no' => 'required|string',
                'state' => 'required|string',
                'zip_code' => 'required|string',
                'city' => 'required|string',
                'phone_no_1' => 'required|string',
                'email' => 'nullable|string',
                'longitude' => 'nullable|string',
                'latitude' => 'nullable|string',
            ]);

            $firstQuestion = Question::findOrFail($request->input('answers.0.question_id'));
            $questionnaire = Questionnaire::create([
                'user_id' => auth()->id(),
                'service_sub_category_id' => $firstQuestion->service_sub_category_id,
            ]);

            foreach ($request->input('answers') as $answerData) {
                $question = Question::findOrFail($answerData['question_id']);
                $answers = is_array($answerData['answer']) ? $answerData['answer'] : [$answerData['answer']];

                foreach ($answers as $singleAnswer) {
                    Answer::create([
                        'questionnaire_id' => $questionnaire->id,
                        'service_sub_category_id' => $question->service_sub_category_id,
                        'question_id' => $answerData['question_id'],
                        'answer' => $singleAnswer,
                    ]);
                }
            }

            if ($request->hasFile('photo')) {
                foreach ($request->file('photo') as $photo) {
                    $imagePath = Helper::fileUpload($photo, 'question', time() . '_' . $photo->getClientOriginalName());

                    AnswerImage::create([
                        'questionnaire_id' => $questionnaire->id,
                        'photo' => $imagePath,
                        'status' => 'Active',
                    ]);
                }
            }

            $data = Answer_2::create([
                'questionnaire_id' => $questionnaire->id,
                'service_sub_category_id' => $firstQuestion->service_sub_category_id,
                'budget' => $request->budget,
                'amount' => $request->amount,
                'type' => $request->type,
                'details' => $request->details,
                'typeofjob' => $request->typeofjob,
                'house_no' => $request->house_no,
                'state' => $request->state,
                'zip_code' => $request->zip_code,
                'city' => $request->city,
                'phone_no_1' => $request->phone_no_1,
                'email' => $request->email,
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
            ]);

            $questionnaire = [
                'questionnaire_id' => $data->questionnaire_id,
            ];

            return $this->success('Answers stored successfully', $questionnaire);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }


    // public function searchdetails($id, $title)
    // {
    //     try {
    //         // dd($title);
    //         if ($title == "Category") {
    //             $details = ServiceCategory::where('id', $id)->first();
    //         } elseif ($title == "SubCategory") {
    //             $details = ServiceSubCategory::where('id', $id)->first();
    //         } else {
    //             return $this->error("No data found for the given ID and title.", 404);
    //         }

    //         // dd($details);
    //         return response()->json([
    //             'status' => true,
    //             'message' => "Data fetched successfully",
    //             'data' => $details,
    //         ], 200);
    //     } catch (Exception $e) {
    //         return $this->error("Failed to fetch data", $e->getMessage());
    //     }
    // }

    public function sub_category($slug)
    {
        try {
            $sub_categories = ServiceSubCategory::with(['questions.options'])->where('slug', $slug)->get();

            return $this->success('Data retrieved successfully', $sub_categories);
        } catch (Exception $e) {
            return $this->error("Failed to fetch data", $e->getMessage());
        }
    }

    public function all_question_answer($id)
    {
        try {
            $questions = ServiceSubCategory::with(['questions.answers', 'answers_2', 'answerimage'])
                ->findOrFail($id);

            return $this->success('Questions and answers fetched successfully.', $questions);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }
}
