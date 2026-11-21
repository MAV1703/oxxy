<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;

class OrderDetails extends Component
{
    public $order;
    public $token;
    
    // Свойства для модалки установки цены
    public $showPriceModal = false;
    public $priceInput = '';

    // Свойство для загрузки результата (дроп-зона)
    public array $resultFile = [];

    // Чат по заказу (null — чат не отображаем)
    public $chatConversation = null;
    public $isChatParticipant = false;

    public function mount($token = null)
    {
        if (!$token) {
            abort(404);
        }

        $this->token = $token;
        $this->loadOrder();

        if (!$this->order) {
            abort(404);
        }

        // Гостевая авторизация (если зашел клиент по ссылке)
        if (!auth()->check() || (auth()->user()->status !== 'admin')) {
            if ($this->order->user_id) {
                Auth::loginUsingId($this->order->user_id);
            }
        }

        // Повторно определяем чат — теперь auth уже установлен
        $this->syncChat();
    }

    // Метод для перезагрузки данных (используется в wire:poll)
    public function loadOrder()
    {
        $this->order = Order::where('token', $this->token)->with('status')->first();
        $this->syncChat();
    }

    // Определяем беседу заказа и проверяем, что текущий юзер — её участник
    private function syncChat(): void
    {
        $this->chatConversation = null;
        $this->isChatParticipant = false;

        if (!$this->order) {
            return;
        }

        $conversation = $this->order->ensureChatConversation();

        if ($conversation && auth()->check()
            && app(\UnseenCodes\Chat\Contracts\ChatManagerContract::class)
                ->isParticipant(auth()->user(), $conversation)) {
            $this->chatConversation = $conversation;
            $this->isChatParticipant = true;
        }
    }

    public function cancelOrder()
    {
        $this->order->update(['is_cancelled' => true]);
        $this->loadOrder();
        $this->dispatch('order-updated'); // Обновляем список
    }

    public function restoreOrder()
    {
        $this->order->update(['is_cancelled' => false]);
        $this->loadOrder();
        $this->dispatch('order-updated'); // Обновляем список
    }

    public function openPriceModal()
    {
        $this->priceInput = $this->order->price;
        $this->showPriceModal = true;
    }

    public function savePrice()
    {
        $this->validate([
            'priceInput' => 'required|numeric|min:0'
        ]);

        // Сохраняем только цену, статус пока не меняем
        $this->order->update([
            'price' => $this->priceInput
        ]);

        $this->showPriceModal = false;
        $this->loadOrder();
        $this->dispatch('order-updated'); // Обновляем список
    }

    public function submitResult()
    {
        $this->validate([
            'resultFile' => 'required|array|size:1',
        ]);

        $resultPath = Storage::disk('public')->putFile(
            'orders/results',
            new File($this->resultFile[0]['path'])
        );

        // Сохраняем файл результата и переводим заказ на согласование (status_id = 4)
        $this->order->update([
            'result_file' => $resultPath,
            'status_id' => 4,
        ]);

        $this->reset('resultFile');
        $this->loadOrder();
        $this->dispatch('order-updated'); // Обновляем список
    }

    // Клиент принимает результат (status_id = 5)
    public function acceptResult()
    {
        abort_unless(auth()->check() && auth()->id() === $this->order->user_id, 403);

        $this->order->update(['status_id' => 5]);
        $this->loadOrder();
        $this->dispatch('order-updated');
    }

    // Клиент возвращает заказ в работу (status_id = 3)
    public function returnToWork()
    {
        abort_unless(auth()->check() && auth()->id() === $this->order->user_id, 403);

        $this->order->update(['status_id' => 3]);
        $this->loadOrder();
        $this->dispatch('order-updated');
    }

    public function render()
    {
        return view('livewire.order-details', [
            'order' => $this->order
        ]);
    }
}