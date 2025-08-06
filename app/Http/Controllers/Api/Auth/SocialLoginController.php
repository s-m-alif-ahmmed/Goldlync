<?php

namespace App\Http\Controllers\Api\Auth;

use Exception;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;


class SocialLoginController extends Controller
{
    use ApiResponse;
    public function socialLogin(Request $request)
    {
        $request->validate([
            'provider_id' => 'required',
            'token' => 'required',
        ]);

        try {
            $socialuser = Socialite::driver('google')->stateless()->userFromToken($request->token);
            if ($socialuser) {
                $user = User::where('email', $socialuser->email)->first();
                if (!$user) {
                    $password = Str::random(16);
                    $user = User::create([
                        'provider_id' => $request->provider_id,
                        'name' => $socialuser->getName(),
                        'email' => $socialuser->email,
                        'password' => Hash::make($password),
                        'avatar' => $socialuser->getAvatar(),
                        'email_verified_at' => now(),
                    ]);
                }
                Auth::login($user);
                $token = auth('api')->login($user);
                $info = User::where('email' , $user->email)->get();
                return $this->success('login Successfully.',[
                    'token' => $token,
                    'user' => $info ,
                ]);
            } else {

                return $this->error('Invalid or Expired Token', 'Unauthorized');
            }
        } catch (Exception $e) {

            return $this->error('Something went wrong', $e->getMessage());
        }
    }
}
