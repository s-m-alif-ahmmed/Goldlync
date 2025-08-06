<?php

namespace App\Http\Controllers\Api\Contact;

use App\Mail\ContactMail;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    use ApiResponse;

    public function send(Request $request)
    {
        $contact = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|string',
            'phone_number' => 'required|string',
            'contact_message' => 'required|string',
        ]);

        if (!$contact) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $contact->errors(),
            ], 422);
        }

        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No admin user found.',
            ], 500);
        }

        // Send email to each admin
        foreach ($admins as $admin) {
            try {
                Mail::to($admin->email)->send(new ContactMail(
                    $request->input('first_name'),
                    $request->input('last_name'),
                    $request->input('email'),
                    $request->input('phone_number'),
                    $request->input('contact_message'),
                ));
            } catch (\Exception $e) {
                \Log::warning("Failed to send contact mail to {$admin->email}: " . $e->getMessage());
                continue; // Skip and continue to next admin
            }
        }


        return $this->success('Mail sent Successfully!', [], 200);
    }


}
