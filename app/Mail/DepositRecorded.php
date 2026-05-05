<?php

namespace App\Mail;

use App\Models\Deposit;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DepositRecorded extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Deposit $deposit)
    {
    }

    public function build(): self
    {
        return $this->subject(__('Deposit Recorded'))
            ->markdown('mail.deposits.recorded', [
                'deposit' => $this->deposit,
                'member' => $this->deposit->member,
            ]);
    }
}
