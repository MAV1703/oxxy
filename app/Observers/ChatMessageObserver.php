<?php

namespace App\Observers;

use App\Jobs\SendUnreadChatNotification;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;

class ChatMessageObserver
{
    public function created(Model $message): void
    {
        $sender = $message->sender;

        if (! $sender || $sender->status === 'admin' || $message->type === 'system') {
            return;
        }

        $isOrderConversation = Order::query()
            ->where('chat_conversation_id', $message->conversation_id)
            ->exists();

        if (! $isOrderConversation) {
            return;
        }

        SendUnreadChatNotification::dispatch($message->conversation_id)
            ->delay(now()->addHour())
            ->afterCommit();
    }
}
