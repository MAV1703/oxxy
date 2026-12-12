<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use UnseenCodes\Chat\Contracts\ChatManagerContract;
use UnseenCodes\Chat\Models\Conversation;

class Order extends Model
{
    protected $casts = [
        'files' => 'array',    'is_urgently' => 'boolean',
        'is_cancelled' => 'boolean',
    ];

    protected $fillable = ['user_id', 'user_name', 'user_phone', 'size', 'date', 'is_urgently', 'description', 'files', 'price', 'status_id', 'is_cancelled', 'result_file', 'chat_conversation_id', 'yookassa_payment_id'];

    protected static function booted(): void
    {
        static::creating(function ($order) {
            if (empty($order->token)) {
                $order->token = (string) Str::uuid();
            }
        });
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chatConversation()
    {
        return $this->belongsTo(Conversation::class, 'chat_conversation_id');
    }

    // Создаёт (или возвращает существующую) беседу заказа: клиент ↔ первый админ
    public function ensureChatConversation(): ?Conversation
    {
        if ($this->chat_conversation_id) {
            return $this->chatConversation;
        }

        $client = $this->user;
        $admin = User::where('status', 'admin')->orderBy('id')->first();

        if (! $client || ! $admin) {
            return null;
        }

        $conversation = app(ChatManagerContract::class)
            ->createPrivateConversation($client, $admin);

        $this->update(['chat_conversation_id' => $conversation->id]);
        $this->setRelation('chatConversation', $conversation);

        return $conversation;
    }
}
