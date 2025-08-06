<?php

namespace App\Http\Controllers\Api\CoinSystem;

use App\Http\Controllers\Controller;
use App\Models\CoinPackage;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CoinPackageController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = CoinPackage::all();

        if ($data) {
            return $this->success('Data Retrieve Successfully!', $data, 200);
        }
        return $this->error("Packages not found", 500);
    }

    public function show($id)
    {
        $data = CoinPackage::find($id);
        if ($data) {
            return $this->success('Data Retrieve Successfully!',$data, 200);
        }
        return $this->error("Data not found", 500);
    }
}
