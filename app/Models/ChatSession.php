<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    public function messages()
{
    return $this->hasMany(ChatMessage::class);
}
    protected $fillable = [
        'session_id', 'user_query', 'context_retrieved',
        'system_response', 'recommendations',
    ];

    protected $casts = [
        'recommendations' => 'array',
    ];
}
