<?php

namespace App\Http\Controllers\Api\Profile;

use App\Models\User;
use App\Helpers\Helper;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProfileController extends Controller{

    use ApiResponse;

    public function profile()
    {
        $info = User::find(auth()->id());
        return $this->success('Profile Information Fetched Successfully', $info);
    }

    public function edit_profile(Request $request){
        $request->validate([
            'name' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'language' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);

        $user = auth()->user();

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Helper::fileDelete($user->photo);
            }
            $imagePath = Helper::fileUpload($request->file('photo'), 'user', time() . '_' . $request->file('photo')->getClientOriginalName());
            $user->photo = $imagePath;
        }
        $user->name = $request->name ?? $user->name;
        $user->address = $request->address ?? $user->address;
        $user->phone = $request->phone ?? $user->phopne;
        $user->language = $request->language ?? $user->language;
        $user->bio = $request->bio ?? $user->bio;

        $user->update();

        return $this->success('Profile Updated Successfully' , $user);
    }
}
