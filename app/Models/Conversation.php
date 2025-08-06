<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'created_by'];

    protected $hidden = ['created_at', 'updated_at','created_by'];
    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): \Illuminate\Database\Eloquent\Relations\HasMany|Conversation
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function messages(): \Illuminate\Database\Eloquent\Relations\HasMany|Conversation
    {
        return $this->hasMany(Message::class);
    }
}
