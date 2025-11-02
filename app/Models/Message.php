<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    //
    protected $fillable = ['user_id','title','body','recipients_count','status'];

    public function recipients()
    {
        return $this->belongsToMany(Recipient::class, 'message_recipient')
                    ->withPivot(['status','twilio_sid','error'])
                    ->withTimestamps();
    }
}
