<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendUnreadChatNotification implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(public string $conversationId) {}

    public function uniqueId(): string
    {
        return $this->conversationId;
    }

    public function uniqueFor(): int
    {
        return 7200;
    }

    public function handle(): void
    {
        $order = Order::query()
            ->where('chat_conversation_id', $this->conversationId)
            ->first();

        if (! $order) {
            return;
        }

        $admins = User::query()
            ->where('status', 'admin')
            ->get();

        if ($admins->isEmpty()) {
            return;
        }

        $adminIds = $admins->pluck('id')->all();
        $messageModel = config('chat.models.message');

        $latestUnreadClientMessage = $messageModel::query()
            ->where('conversation_id', $this->conversationId)
            ->whereNotIn('sender_id', $adminIds)
            ->whereDoesntHave('readReceipts', fn ($query) => $query->whereIn('user_id', $adminIds))
            ->latest()
            ->first();

        if (! $latestUnreadClientMessage) {
            return;
        }

        $messagePreview = trim((string) ($latestUnreadClientMessage->body ?? ''));

        if ($messagePreview === '' && $latestUnreadClientMessage->type === 'file') {
            $messagePreview = 'Вложение';
        }

        $messagePreview = preg_replace('/\s+/u', ' ', $messagePreview) ?? '';

        if (mb_strlen($messagePreview) > 30) {
            $messagePreview = mb_substr($messagePreview, 0, 30).'…';
        }

        $orderLink = route('order.show', ['token' => $order->token]);
        $messageText = "Новое сообщение в заказе.\n"
            ."👤 Имя: {$order->user_name}\n"
            ."📞 Телефон: {$order->user_phone}\n"
            ."✉️ Сообщение: \"{$messagePreview}\"\n"
            ."🔗 Ссылка на заказ: {$orderLink}";

        foreach ($admins as $admin) {
            if (! $admin->max_id) {
                continue;
            }

            try {
                $response = Http::withOptions([
                    'verify' => config('services.max.cert_path'),
                ])
                    ->withHeaders([
                        'Authorization' => config('services.max.token'),
                    ])
                    ->connectTimeout(5)
                    ->timeout(15)
                    ->post('https://platform-api2.max.ru/messages?user_id='.$admin->max_id, [
                        'text' => $messageText,
                    ]);

                if ($response->failed()) {
                    Log::warning('MAX chat notification failed', [
                        'order_id' => $order->id,
                        'admin_id' => $admin->id,
                        'status' => $response->status(),
                    ]);
                }
            } catch (Throwable $exception) {
                Log::warning('MAX chat notification request failed', [
                    'order_id' => $order->id,
                    'admin_id' => $admin->id,
                    'exception' => $exception->getMessage(),
                ]);
            }
        }
    }
}
