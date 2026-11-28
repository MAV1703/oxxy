<div>
    <!-- Фильтр -->
    <div class="mb-4">
        <label class="text-sm text-gray-500 font-daysOne">Фильтр по статусу:</label>
        <select 
            wire:model.live="statusFilter" 
            class="w-full mt-1 rounded-lg border-gray-300 focus:ring-[#ff0080] focus:border-[#ff0080] font-daysOne text-[#0f2a55]"
        >
            <option value="active">Активные</option>
            <option value="completed">Завершенные</option>
            <option value="all">Все</option>
        </select>
    </div>

    <!-- Цикл по заказам -->
    <div class="flex flex-col gap-2 mt-4 md:max-h-[70vh] md:overflow-y-auto md:pr-1">
        @forelse($orders as $order)
            <livewire:order-in-list :order="$order" :key="$order->id" />
        @empty
            <p class="text-sm text-center text-gray-400 py-4 font-daysOne">Заказов не найдено</p>
        @endforelse
    </div>
</div>