<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Traits\ApiResponse;

class FAQController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $content = FAQ::query()->get();
        return $this->success('Fetched Help Desk Successfully' , $content);
    }
}
