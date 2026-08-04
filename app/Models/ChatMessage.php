<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'chat_session_id',
        'role',
        'message',
        'retrieved_context',
        'recommendations',
        'response_time',
        'similarity_score'
    ];

    protected $casts = [
        'recommendations' => 'array',
    ];

    public function session()
    {
        return $this->belongsTo(ChatSession::class,'chat_session_id');
    }
}