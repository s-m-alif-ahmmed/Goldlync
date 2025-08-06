<?php

namespace App\Http\Controllers\Api\Blog;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $per_page = $request->per_page;

        $blogs = Blog::where('status', true)->latest()->select('id', 'title', 'thumbnail', 'service_sub_category_id', 'created_at');

        if ($per_page) {
            $data = $blogs->paginate($per_page);
        } else {
            $data = $blogs->get();
        }

        // Format created_at for each blog
        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('M d, Y'); // e.g., Oct 19, 2025
        });

        $data->load('subCategory:id,category_id,title');

        if ($data) {
            return $this->success('Data Retrieve Successfully!',   $data,200);
        }

        return $this->error("Blogs not found", 404);
    }

    public function show($id)
    {
        $data = Blog::where('status', true)
            ->with('subCategory:id,category_id,title')
            ->find($id);

        $data->created_date = $data->created_at->format('M d, Y');

        if ($data) {
            return $this->success('Data Retrieve Successfully!', $data, 200);
        }

        // Return error if the blog doesn't exist
        return Helper::jsonErrorResponse("Blog not found",  404);
    }

}
