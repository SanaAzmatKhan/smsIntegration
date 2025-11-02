<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Jobs\SendSmsJob;
use App\Models\Recipient;
use Illuminate\Http\Request;
use App\Imports\RecipientsImport;
use Maatwebsite\Excel\Facades\Excel;

class SmsController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'recipients' => Recipient::latest()->get(),
            'messages' => Message::latest()->get(),
        ]);
    }

    public function uploadRecipients(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,csv']);
        Excel::import(new RecipientsImport, $request->file('file'));
        return back()->with('success', 'Recipients uploaded successfully.');
    }

    public function sendSms(Request $request)
    {
        $request->validate(['body' => 'required|string|max:1600']);
        $message = Message::create([
            'user_id' => auth()->id(),
            'body' => $request->body,
            'status' => 'sending',
        ]);

        $recipients = Recipient::pluck('id');
        foreach ($recipients as $rid) {
            $message->recipients()->attach($rid, ['status' => 'queued']);
            SendSmsJob::dispatch($message->id, $rid);
        }

        return back()->with('success', 'Messages queued for sending.');
    }
}
