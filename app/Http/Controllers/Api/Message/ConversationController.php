<?php

namespace App\Http\Controllers\Api\Message;

use App\Traits\ApiResponse;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Enums\ConversationType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ConversationParticipant;

class ConversationController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $authUserId = Auth::id();
        $conversations = Conversation::whereHas('participants', function ($query) use ($authUserId) {
            $query->where('user_id', $authUserId);
        })
            ->with(['participants' => function ($query) use ($authUserId) {
                $query->where('user_id', '!=', $authUserId)
                    ->with(['user']);
            }])
            ->with(['messages' => function ($query) {
                $query->latest()->first();
            }])
            ->latest()
            ->get()
            ->map(function ($conversation) {
                return [
                    'id' => $conversation->id,
                    'recipient' => $conversation->participants->first()?->user,
                    'last_message' => $conversation?->messages->first(),
                ];
            });
        return $this->success('Conversations list',$conversations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'participant' => 'required|exists:users,id',
        ]);

        $authUserId = Auth::id();
        $otherUserId = $request->participant;

        if ($authUserId == $otherUserId) {
            return $this->error('You cannot start a conversation with yourself.');
        }

        $existingConversation = Conversation::where('type', ConversationType::PRIVATE)
            ->whereHas('participants', function ($query) use ($authUserId) {
                $query->where('user_id', $authUserId);
            })
            ->whereHas('participants', function ($query) use ($otherUserId) {
                $query->where('user_id', $otherUserId);
            })
            ->first();

        if ($existingConversation) {
            return $this->success('Conversation already started.', $existingConversation->load('participants.user'));
        }
        $conversation = Conversation::create([
            'type' => ConversationType::PRIVATE,
            'created_by' => Auth::id(),
        ]);

        ConversationParticipant::insert([[
            'conversation_id' => $conversation->id,
            'user_id' => $authUserId,
            'role' => 'member',
        ],[
            'conversation_id' => $conversation->id,
            'user_id' => $otherUserId,
            'role' => 'member',
        ]]);

        return $this->success('Conversation created successfully.',$conversation->load('participants.user'));
    }

    public function show($id)
    {
        $conversation = Conversation::with(['participants.user'])->findOrFail($id);
        return $this->success('Conversation retrieved successfully', $conversation);
    }



}
