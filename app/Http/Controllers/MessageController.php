<?php

namespace App\Http\Controllers;

use SendSmsJob;
use App\Models\Message;
use App\Models\Recipient;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    //
    // app/Http/Controllers/MessageController.php
public function sendBulk(Request $request)
{
    $request->validate([
        'body' => 'required|string|max:1600', // SMS length depends on encoding
        'recipient_ids' => 'array', // optional set of IDs, else all
    ]);

    $recipientIds = $request->input('recipient_ids', Recipient::pluck('id')->toArray());
    $count = count($recipientIds);

    $message = Message::create([
        'user_id' => $request->user()->id ?? null,
        'body' => $request->body,
        'recipients_count' => $count,
        'status' => 'sending',
    ]);

    // attach recipients with pivot queued
    foreach ($recipientIds as $rid) {
        $message->recipients()->attach($rid, ['status' => 'queued']);
        // dispatch a job for each recipient (or chunk them)
        SendSmsJob::dispatch($message->id, $rid);
    }

    return response()->json(['ok' => true, 'message_id' => $message->id]);
}

}
