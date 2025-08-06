<?php

namespace App\Http\Controllers\Api\CostEstimate;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = Budget::where('status', 'Active')->get();

        if ($data) {
            return $this->success('Data Retrieve Successfully!', $data, 200);
        }
        return $this->error("Budgets not found", 500);
    }

    public function show($id)
    {
        $data = Budget::find($id);
        if ($data) {
            return $this->success('Data Retrieve Successfully!',$data, 200);
        }
        return $this->error("Data not found", 500);
    }

}
