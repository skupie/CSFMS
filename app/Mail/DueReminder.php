<?php

namespace App\Mail;

use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DueReminder extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Member $member, public array $dueSummary)
    {
    }

    public function build(): self
    {
        return $this->subject(__('Monthly Due Reminder'))
            ->markdown('mail.dues.reminder', [
                'member' => $this->member,
                'dueSummary' => $this->dueSummary,
            ]);
    }
}
