<?php

namespace App\Http\Controllers\Api\Pro;

use App\Helpers\Helper;
use App\Models\Portfolio;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ServiceSubCategory;
use App\Http\Controllers\Controller;
use Exception;

class PortfolioController extends Controller
{
    use ApiResponse;

    public function index()
    {

        try {
            $project_list = Portfolio::where('pro_id', auth()->id())->get();

            $project_list->transform(function ($project) {
                $subcategory = ServiceSubCategory::where('title', $project->sub_category)->first();
                $project->sub_category_slug = $subcategory?->slug ?? null;
                return $project;
            });

            return $this->success('Fetched All Data Successfully', $project_list);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            // Validate the incoming request
            $request->validate([
                'name' => 'required|string',
                'sub_category_id' => 'required|exists:service_sub_categories,id', // Ensure valid sub_category_id
                'description' => 'required|string',
                'banner' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'before_work' => 'required|string',
                'after_work' => 'required|string',
                'before_work_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'after_work_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            // Fetch the sub-category using the provided sub_category_id
            $subcategory = ServiceSubCategory::findOrFail($request->sub_category_id);

            // Handle file uploads
            if ($request->hasFile('banner')) {
                $banner = Helper::fileUpload($request->file('banner'), 'project', time() . '_' . $request->file('banner')->getClientOriginalName());
            }
            if ($request->hasFile('before_work_image')) {
                $before_work_image = Helper::fileUpload($request->file('before_work_image'), 'project', time() . '_' . $request->file('before_work_image')->getClientOriginalName());
            }
            if ($request->hasFile('after_work_image')) {
                $after_work_image = Helper::fileUpload($request->file('after_work_image'), 'project', time() . '_' . $request->file('after_work_image')->getClientOriginalName());
            }

            // Create the portfolio
            $portfolio = Portfolio::create([
                'pro_id' => auth()->id(),
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'sub_category_id' => $subcategory->id, // Save the sub_category_id
                'description' => $request->description,
                'banner' => $banner,
                'before_work' => $request->before_work,
                'after_work' => $request->after_work,
                'before_work_image' => $before_work_image,
                'after_work_image' => $after_work_image,
            ]);

            return $this->success('Project Created Successfully', $portfolio);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }


    public function subcategory()
    {
        try {
            $sub_category = ServiceSubCategory::orderBy('title', 'asc')->pluck('id', 'title');
            return $this->success('Sub Category List Fetched Successfully', $sub_category);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }
}
