<?php

namespace App\Console\Commands;

use App\Mail\DueReminder;
use App\Models\Member;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class SendDueReminderEmails extends Command
{
    protected $signature = 'app:send-due-reminder-emails';

    protected $description = 'Send monthly due reminders to members with outstanding balances';

    public function handle(): int
    {
        $now = Carbon::now('Asia/Dhaka');

        Member::with('user')
            ->chunk(100, function ($members) use ($now) {
                foreach ($members as $member) {
                    if (! $member->email) {
                        continue;
                    }

                    $summary = $member->dueSummary();
                    $filtered = collect($summary['months'] ?? [])
                        ->filter(fn ($due) => $due['year'] < $now->year || ($due['year'] === $now->year && $due['month'] <= $now->month))
                        ->values();

                    if ($filtered->isEmpty()) {
                        continue;
                    }

                    $payload = [
                        'total' => $filtered->sum('amount'),
                        'months' => $filtered->all(),
                    ];

                    Mail::to($member->email)->queue(new DueReminder($member, $payload));
                }
            });

        $this->info('Due reminder emails dispatched.');

        return self::SUCCESS;
    }
}
