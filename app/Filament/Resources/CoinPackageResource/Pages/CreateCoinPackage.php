<?php

namespace App\Filament\Resources\CoinPackageResource\Pages;

use App\Filament\Resources\CoinPackageResource;
use Filament\Actions;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use App\Mail\PromoCoinPackageMail;
use Illuminate\Support\Facades\Mail;

class CreateCoinPackage extends CreateRecord
{
    protected static string $resource = CoinPackageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index'); // Redirect to CMS index page
    }

    protected function afterCreate(): void
    {

        $coinPackage = $this->record;

        // // Get all Pro users
        $pros = User::where('role', 'pro')->get();

        foreach ($pros as $user) {
            try {
                Mail::to($user->email)->send(new PromoCoinPackageMail($user, $coinPackage));
            } catch (\Exception $e) {
                \Log::error("Failed to send coupon to {$user->email}: " . $e->getMessage());
            }
        }
    }

}
