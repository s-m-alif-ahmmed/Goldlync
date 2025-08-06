<?php

namespace App\Http\Controllers\Api\Message;

use App\Helpers\Helper;
use App\Models\Message;
use App\Events\MessageSent;
use App\Models\MessageRead;
use App\Traits\ApiResponse;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Enums\ConversationType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ConversationParticipant;

class MessageController extends Controller
{
    use ApiResponse;

    public function index($conversationId)
    {
        // Verify user is a participant
        if (!$this->isParticipant($conversationId)) {
            return $this->error('Unauthorized', 403);
        }

        $messages = Message::where('conversation_id', $conversationId)
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $messages->getCollection()->transform(function ($message) {
            if ($message->relationLoaded('sender') && $message->sender) {
                $message->sender->makeHidden([
                    'email',
                    'address',
                    'phone',
                    'language',
                ]);
            }
            return $message;
        });
        // Mark messages as read
        $this->markMessagesAsRead($conversationId);
        return $this->pagination('Messages retrieved successfully', $messages);
    }

    public function store(Request $request, $conversationId)
    {
        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file',
        ]);

        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $path = Helper::fileUpload($request->file('attachment'), 'messages/attachments', getFileName($request->file('attachment')));
        } else {
            $path = null;
        }

        $message = Message::create([
            'conversation_id' => $conversationId,
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'attachment' => $path,
            'is_read' => false,
        ]);
        $message = $message->load('sender');
        if ($message->sender) {
            $message->sender->makeHidden([
                'email',
                'address',
                'phone',
                'language',
            ]);
        }
        broadcast(new MessageSent($message))->toOthers();
        return $this->success('Message send successfully', $message);
    }

    private function isParticipant($conversationId)
    {
        return ConversationParticipant::where('conversation_id', $conversationId)
            ->where('user_id', Auth::id())
            ->exists();
    }

    private function findExistingOneToOneConversation($recipientId)
    {
        return Conversation::whereHas('participants', function ($query) use ($recipientId) {
            $query->where('user_id', $recipientId);
        })
            ->whereHas('participants', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->where('type', ConversationType::PRIVATE)
            ->first();
    }

    private function markMessagesAsRead($conversationId)
    {
        $unreadMessages = Message::where('conversation_id', $conversationId)
            ->where('sender_id', '!=', Auth::id())
            ->whereDoesntHave('reads', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();

        foreach ($unreadMessages as $message) {
            MessageRead::create([
                'message_id' => $message->id,
                'user_id' => Auth::id(),
                'read_at' => now(),
            ]);
        }
    }
}
