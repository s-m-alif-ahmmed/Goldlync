<?php

namespace App\Http\Controllers\Api\ExploreProject;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Traits\ApiResponse;

class ExploreProjectController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $categories = ServiceCategory::where('explore_project', 1)
            ->with([
                'portfolios' => function ($query) {
                    $query->latest()->take(4)
                        ->with(['serviceSubCategory:id,title']); // Only select the 'id' and 'title' columns
                },
            ])
            ->get();
        return $this->success('Explore Project Fetched Successfully', $categories);
    }
}
