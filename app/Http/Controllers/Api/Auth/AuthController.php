<?php

namespace App\Http\Controllers\Api\Auth;

use App\Traits\ApiResponse;
use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomerSignUpMail;

class AuthController extends Controller
{
    use ApiResponse;
    public function register(Request $request)
    {
        $validdata = $request->validate([
            "name" => "required|string|max:50",
            "email" => "required|string|email|unique:users",
            "password" => "required|string|min:6|confirmed",
            "role" => "nullable|string",
            "address" => "nullable|string",
            "phone" => "nullable|string",
            "language" => "nullable|string",
        ]);
        // dd($validdata);
        $user = User::create([
            "name" => $validdata["name"],
            "email" => $validdata["email"],
            "password" => bcrypt($validdata["password"]),
            "role" => $validdata["role"] ?? null,
            "address" => $validdata["address"] ?? null,
            "phone" => $validdata["phone"] ?? null,
            "language" => $validdata["language"] ?? null,
        ]);
        auth('api')->factory()->setTTL(43200);
        $token = auth('api')->login($user);

        if($validdata["role"] == 'user'){
            try {
                Mail::to($user->email)->send(new CustomerSignUpMail($user));
                \Log::info("Mail sent to: " . $user->email);
            } catch (\Exception $e) {
                \Log::error("Failed to send mail to {$user->email}: " . $e->getMessage());
            }
        }
    
        return $this->respondWithToken($token);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if ($token = auth('api')->attempt($credentials)) {
            $user = auth('api')->user();

            if ($user->role === 'admin') {
                return response()->json(['error' => 'Unauthorized. Only Users can log in here.'], 403);
            }

            // Replace null values with empty strings
            $user = array_map(function ($value) {
                return $value === null ? '' : $value;
            }, $user->toArray());

            auth('api')->factory()->setTTL(43200);
            return response()->json([
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in'=> auth('api')->factory()->getTTL() * 60,
                'user' => $user,
            ]);

        }
        return $this->error('Unauthorized', 'error');
    }

    // public function view_profile()
    // {
    //     return response()->json(auth('api')->user());
    // }

    public function logout(Request $request)
    {
        try {

            $token = JWTAuth::getToken();
            JWTAuth::invalidate($token);
            // return $this->success('Logout Successfully');
            return response()->json([
                'status' => true,
                'message' => 'Logout Successfully',
            ],200);
        } catch (Exception $e) {
            return $this->error('Could not log out, please try again.' . $e->getMessage());
        }
    }

    public function refresh()
    {
        auth('api')->factory()->setTTL(43200);

        return $this->respondWithToken($this->guard()->refresh());
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }

    public function guard()
    {
        return Auth::guard();
    }
}
