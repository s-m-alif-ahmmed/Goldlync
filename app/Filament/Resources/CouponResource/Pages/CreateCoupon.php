<?php

namespace App\Filament\Resources\CouponResource\Pages;

use App\Filament\Resources\CouponResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;
use App\Mail\CouponNotification;
use Illuminate\Support\Facades\Mail;

class CreateCoupon extends CreateRecord
{
    protected static string $resource = CouponResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index'); // Redirect to index page after creation
    }


    protected function afterCreate(): void
    {

        $coupon = $this->record;

        // // Get all Pro users
        $pros = User::where('role', 'pro')->get();

        foreach ($pros as $user) {
            try {
                Mail::to($user->email)->queue(new CouponNotification($user, $coupon));
            } catch (\Exception $e) {
                \Log::error("Failed to send coupon to {$user->email}: " . $e->getMessage());
            }
        }
    }

}
