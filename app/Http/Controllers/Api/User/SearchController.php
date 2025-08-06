<?php

namespace App\Http\Controllers\Api\User;

use Exception;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use App\Http\Controllers\Controller;

class SearchController extends Controller
{
    use ApiResponse;
    public function index(Request $request)
    {

        try {
            $keyword = $request->input('search');

            // dd($keyword);

            $servicecategory = ServiceCategory::when($keyword, function ($query, $search) {
                $query->where('title', 'LIKE', "%{$search}%");
            })->get();

            $servicesubcategory = ServiceSubCategory::when($keyword, function ($query, $search) {
                $query->where('title', 'LIKE', "%{$search}%");
            })->get();

            $result = $servicecategory->concat($servicesubcategory);

            $formattedResults = $result->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'type' => $item instanceof ServiceCategory ? 'Category' : 'SubCategory',
                    'slug' => $item->slug,
                    'description' => $item->description ?? null,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            });

            return $this->success('Search results fetched successfully.', $formattedResults);
        } catch (Exception $e) {
            return $this->error('Something Went Wrong', $e->getMessage());
        }
    }

    public function searchDetails($id, $title)
    {
        try {
            // dd($title);
            if ($title == "Category") {
                $details = ServiceCategory::where('id', $id)->first();
            } elseif ($title == "SubCategory") {
                $details = ServiceSubCategory::where('id', $id)->first();
            } else {
                return $this->error("No data found for the given ID and title.", 404);
            }

            return $this->success('Data fetched successfully', $details);
        } catch (Exception $e) {
            return $this->error("Failed to fetch data", $e->getMessage());
        }
    }
}
