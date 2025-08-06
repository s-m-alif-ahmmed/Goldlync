<?php

namespace App\Http\Controllers\Api\Pro;

use App\Traits\ApiResponse;
use Exception;
use Illuminate\Routing\Controller;

class ManageAccountController extends Controller
{
    use ApiResponse;

    public function destroy()
    {
        try{
            $user = auth()->user();
            $user->delete();

            return $this->ok('Account Deleted Successfully');
        }catch(Exception $e){
            return $this->error('Something Went Wrong' , $e->getMessage());
        }
    }
}
