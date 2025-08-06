<?php

namespace App\Http\Controllers\Api\CostEstimate;

use App\Models\CostEstimat;
use App\Traits\ApiResponse;
use App\Models\ServiceSubCategory;
use App\Http\Controllers\Controller;

class CostEstimateController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $content = CostEstimat::where('status', true)->with('blog')->get();

        // return $this->success('Cost-Estimate Fetched Successfully' , $content);

        $data = $content->map(function ($content) {
            $subcategoryTitle = null;

            // Check if blog exists and fetch subcategory title
            if ($content->blog && $content->blog->service_sub_category_id) {
                $subcategory = ServiceSubCategory::find($content->blog->service_sub_category_id);
                $subcategoryTitle = $subcategory ? $subcategory->title : null;
            }

            return [
                'id' => $content->id,
                'blog_id' => $content->blog_id,
                'price' => $content->price,
                'blog' => [
                    'id' => $content->blog->id,
                    'service_sub_category_id' => $content->blog->service_sub_category_id,
                    'service_sub_category_name' => $subcategoryTitle,
                    'title' => $content->blog->title,
                    'thumbnail' => $content->blog->thumbnail,
                    'content' => $content->blog->content,
                ]
            ];
        });
        return response()->json([
            'status' => true,
            'message' => 'Cost-Estimate Fetched Successfully',
            'data' => $data,
        ]);
    }
}
