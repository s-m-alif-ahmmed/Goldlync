<?php

namespace App\Http\Controllers\Api\DynamicPage;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\DynamicPage;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DynamicPageController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = DynamicPage::where('status', 'Active')->get();
        if ($data) {
            return $this->success('Data Retrieve Successfully!', $data, 200);
        }
        return Helper::jsonErrorResponse("Data not found", 500);
    }

    public function show($slug)
    {
        $data = DynamicPage::where('status', 'Active')->where('page_slug', $slug)->first();
        if ($data) {
            return $this->success('Data Retrieve Successfully!',$data, 200);
        }
        return Helper::jsonErrorResponse("Data not found", 500);
    }
}
