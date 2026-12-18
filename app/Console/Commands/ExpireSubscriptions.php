<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';

    protected $description = 'Marca como vencidas las suscripciones activas cuya fecha terminó.';

    public function handle(): int
    {
        $count = Subscription::query()
            ->whereIn('status', ['active', 'trialing'])
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->update(['status' => 'past_due']);

        $this->info("Suscripciones marcadas como vencidas: {$count}.");

        return self::SUCCESS;
    }
}
