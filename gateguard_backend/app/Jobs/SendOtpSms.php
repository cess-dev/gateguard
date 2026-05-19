<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use AfricasTalking\SDK\AfricasTalking;

class SendOtpSms implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(
        public string $phone,
        public string $code
    ) {}

    public function handle(): void
    {
        $AT  = new AfricasTalking(env('AT_USERNAME'), env('AT_API_KEY'));
        $sms = $AT->sms();

        $sms->send([
            'to'      => $this->phone,
            'message' => "Your School Gate code is: {$this->code}. Expires in 10 mins. Do not share.",
            'from'    => env('AT_FROM'),
        ]);
    }
}