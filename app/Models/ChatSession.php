<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;

class ChatSession extends Model
{
    use MassPrunable;

    public function prunable(): Builder
    {
        return static::where('created_at', '<=', now()->subDays(30));
    }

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
