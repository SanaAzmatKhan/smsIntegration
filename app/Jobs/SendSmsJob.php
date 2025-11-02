<?php
// app/Jobs/SendSmsJob.php
use Twilio\Rest\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $messageId;
    public $recipientId;
    public $tries = 3;

    public function __construct($messageId, $recipientId)
    {
        $this->messageId = $messageId;
        $this->recipientId = $recipientId;
    }

    public function handle()
    {
        $message = Message::find($this->messageId);
        $recipient = Recipient::find($this->recipientId);
        if (! $message || ! $recipient) {
            return;
        }

        $twilioSid = config('services.twilio.sid');
        $twilioToken = config('services.twilio.token');
        $twilioFrom = config('services.twilio.from');

        $client = new Client($twilioSid, $twilioToken);

        try {
            $sms = $client->messages->create(
                $recipient->phone,
                [
                    'from' => $twilioFrom,
                    'body' => $message->body
                ]
            );

            // update pivot row status
            DB::table('message_recipient')
                ->where('message_id', $message->id)
                ->where('recipient_id', $recipient->id)
                ->update(['status' => 'sent', 'twilio_sid' => $sms->sid, 'updated_at' => now()]);

        } catch (\Exception $e) {
            DB::table('message_recipient')
                ->where('message_id', $message->id)
                ->where('recipient_id', $recipient->id)
                ->update(['status' => 'failed', 'error' => $e->getMessage(), 'updated_at' => now()]);
            // optionally rethrow to let the queue retry, depending on exception type
            throw $e;
        }

        // After each job, you may want to track overall progress (optional)
        // example: decrement queued count and if all done mark message->status=completed
    }
}
