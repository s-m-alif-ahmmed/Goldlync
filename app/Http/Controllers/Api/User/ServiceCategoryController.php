<?php

namespace App\Http\Controllers\Api\User;

use App\Traits\ApiResponse;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;


class ServiceCategoryController extends Controller
{
    use ApiResponse;


    public function index()
    {
        try {
            $categories = ServiceCategory::all();
            return $this->success('Category retrieved successfully', $categories);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function show($slug)
    {
        try {
            $category = ServiceCategory::where('slug', $slug)
                ->with('subCategories')
                ->firstOrFail();
            return $this->success('Category retrieved successfully', $category);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e);
        }
    }
}
