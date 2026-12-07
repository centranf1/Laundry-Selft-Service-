<?php

namespace App\Console\Commands;

use App\Services\Session\SessionService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sessions:expire')]
#[Description('Schedule OFF commands for usage sessions that have reached their end time')]
class ExpireUsageSessions extends Command
{
    public function handle(SessionService $sessions): int
    {
        $count = $sessions->expireDueSessions();
        $this->info("Scheduled {$count} session expiry command(s).");

        return self::SUCCESS;
    }
}
