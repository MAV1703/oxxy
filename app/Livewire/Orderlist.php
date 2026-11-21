<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Session;
use App\Models\Order;

class OrderList extends Component
{
    #[Session]
    public $statusFilter = 'active';

    protected $listeners = ['order-updated' => 'render'];

    public function render()
    {
        // Подгружаем user и status, сортируем по дате
        $query = Order::query()->with('status')->latest();

        // Фильтруем по ID статусов
        if ($this->statusFilter === 'active') {
			// Активные: не выполненные (id 5) и НЕ отмененные
			$query->where('status_id', '!=', 5)
				->where('is_cancelled', false);
          
		} elseif ($this->statusFilter === 'completed') {
			// Завершенные: Выполненные (id 5) ИЛИ Отмененные
			$query->where(function($q) {
				$q->where('status_id', 5)
				->orWhere('is_cancelled', true);
			});
		}
        // Если 'all' — ничего не добавляем, показываем всё

        $orders = $query->get();

        return view('livewire.orderlist', [
            'orders' => $orders
        ]);
    }
}