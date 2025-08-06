<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\OpportunityReminderMail;
use Carbon\Carbon;

class SendOpportunityReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:send-opportunity-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send opportunity reminder emails to pro users based on location match';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $opportunityOrders = Order::whereNull('first_pro')
            ->whereNull('second_pro')
            ->whereNull('third_pro')
            ->whereNull('confirm_pro')
            ->where('status', '!=', 'Cancel')
            ->whereDate('created_at', '<=', now()->subDays(3))
            ->with('questionnaire.answer2:id,questionnaire_id,city,zip_code')
            ->get();

        if ($opportunityOrders->isEmpty()) {
            $this->info('No opportunity orders older than 3 days found.');
            return;
        }

        foreach ($opportunityOrders as $order) {
            $answer2 = $order->questionnaire->answer2 ?? null;
            if (!$answer2) continue;

            $city = $answer2->city;
            $zip = $answer2->zip_code;

            $pros = User::where('role', 'pro')
                ->where(function ($query) use ($city, $zip) {
                    $query->where('address', 'like', '%' . $city . '%')
                          ->orWhere('address', 'like', '%' . $zip . '%');
                })
                ->get();

            foreach ($pros as $pro) {
                try {
                    Mail::to($pro->email)->send(new OpportunityReminderMail($pro));
                    \Log::info("Opportunity mail sent to: {$pro->email} for Order #{$order->id}");
                } catch (\Exception $e) {
                    \Log::warning("Failed to send opportunity mail to {$pro->email}: " . $e->getMessage());
                }
            }
        }

        $this->info('Opportunity reminders sent successfully.');
    }
}
