<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Order;

class OrderInList extends Component
{
    // Livewire автоматически "загидратирует" модель, переданную из родителя
    public Order $order;

    // Обновляем данные заказа при изменениях (отмена, цена и т.д.)
    #[On('order-updated')]
    public function refreshOrder()
    {
        $this->order->refresh();
    }

    public function render()
    {
        // Есть ли непрочитанные сообщения в чате по этому заказу
        $hasUnreadChat = false;
        if (auth()->check() && $this->order->chat_conversation_id) {
            $conversation = $this->order->chatConversation;
            $hasUnreadChat = $conversation
                && auth()->user()->unreadCountIn($conversation) > 0;
        }

        return view('livewire.order-in-list', [
            'hasUnreadChat' => $hasUnreadChat,
        ]);
    }
}
