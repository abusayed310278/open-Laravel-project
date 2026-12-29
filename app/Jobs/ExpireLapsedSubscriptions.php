<?php

namespace App\Jobs;

use App\Enums\SubscriptionStatus;
use App\Models\ListingCredit;
use App\Models\Subscription;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

/**
 * Daily sweep: transition overdue subscriptions from 'active' to 'expired'
 * when their ends_at timestamp has passed, and zero out expired listing credits.
 */
class ExpireLapsedSubscriptions implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $now = now();

        $expiredSubscriptionsCount = Subscription::query()
            ->where('status', SubscriptionStatus::Active)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', $now)
            ->update([
                'status' => SubscriptionStatus::Expired,
            ]);

        $expiredCreditsCount = ListingCredit::query()
            ->where('remaining_credits', '>', 0)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->update([
                'remaining_credits' => 0,
            ]);

        if ($expiredSubscriptionsCount > 0 || $expiredCreditsCount > 0) {
            Log::info("ExpireLapsedSubscriptions: Expired {$expiredSubscriptionsCount} subscription(s) and {$expiredCreditsCount} listing credit record(s).");
        }
    }
}
