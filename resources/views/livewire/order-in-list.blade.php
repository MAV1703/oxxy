@php
    // Определяем цвета статусов
    $statusColor = 'bg-gray-100 text-gray-600'; 
    
    if ($order->status) {
        $name = mb_strtolower($order->status->name);
        
        if (str_contains($name, 'работ')) {
            $statusColor = 'bg-green-100 text-green-700 border border-green-200'; 
        } elseif (str_contains($name, 'ожид') || str_contains($name, 'оплат')) {
            $statusColor = 'bg-yellow-100 text-yellow-700 border border-yellow-200'; 
        } elseif (str_contains($name, 'выполн')) {
            $statusColor = 'bg-yellow-50 text-yellow-600 border border-yellow-200'; 
        } elseif (str_contains($name, 'согл') || str_contains($name, 'принят')) {
            $statusColor = 'bg-blue-100 text-blue-700 border border-blue-200'; 
        }
    }

    // Проверяем, является ли заказ "завершенным" (выполнен или отменен)
    // Предполагаем, что статус "Выполнен" имеет id 5 (или проверяем по названию)
    $isCompleted = $order->is_cancelled || ($order->status_id == 5) || ($order->status && mb_strpos(mb_strtolower($order->status->name), 'выполн') !== false);
    
    // Активный срочный заказ (на который нужно обратить внимание)
    $isUrgentActive = $order->is_urgently && !$isCompleted;
@endphp

<a 
    href="{{ $order->token ? route('order.show', $order->token) : '#' }}" 
    class="block p-4 rounded-xl border transition-all duration-200 cursor-pointer group
    {{ $isCompleted 
        ? 'opacity-60 grayscale-[50%] border-gray-200 hover:border-gray-300 hover:shadow-none bg-white' 
        : ($isUrgentActive 
            ? 'bg-[#ff0080]/5 border-[#ff0080] shadow-[0_0_15px_rgba(255,0,128,0.15)] hover:border-[#ff0080] hover:shadow-[0_4px_20px_rgba(255,0,128,0.25)]' 
            : 'bg-white border-gray-100 hover:border-[#ff0080] hover:shadow-[0_4px_12px_rgba(255,0,128,0.1)]') 
    }}"
>
    <div class="flex justify-between items-start gap-3">
        
        <!-- Левая часть: Превью, Имя, Телефон -->
        <div class="flex gap-3 items-center overflow-hidden">
            
            <!-- Превью (без лишней рамки) -->
            <div class="w-12 h-12 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden relative">
                @php
                    $firstImage = null;
                    if (!empty($order->files)) {
                        $filesArray = is_array($order->files) ? $order->files : [$order->files];
                        $firstImage = $filesArray[0] ?? null;
                    }
                @endphp

                @if($firstImage)
                    <img src="{{ Storage::disk('public')->url($firstImage) }}" class="w-full h-full object-cover" alt="preview" loading="lazy">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Имя и телефон -->
            <div class="truncate">
                <p class="font-bold text-[#0f2a55] font-daysOne truncate {{ $order->is_cancelled ? 'line-through' : '' }}">
                    {{ $order->user_name ?? 'Гость' }}
                </p>
                <p class="text-xs text-gray-500 mt-0.5 truncate">
                    {{ $order->user_phone ?? 'Без телефона' }}
                </p>
            </div>
        </div>

        <!-- Правая часть: Время и Срочность -->
        <div class="text-right flex-shrink-0 flex flex-col items-end gap-1">
            <span class="text-[10px] text-gray-400 font-medium">
                {{ $order->created_at->isToday() ? $order->created_at->format('Сегодня, H:i') : $order->created_at->format('d.m.y H:i') }}
            </span>
            <!-- Плашка "Срочно" только для активных -->
            @if($isUrgentActive)
                <span class="text-[9px] font-bold uppercase tracking-wider text-[#ff0080] bg-[#ff0080]/10 px-1.5 py-0.5 rounded">
                    Срочно
                </span>
            @endif
        </div>
    </div>
    
    <!-- Нижняя часть: Статус и стрелочка -->
    <div class="mt-3 flex justify-between items-center">
        <div class="flex items-center gap-2">
        @if($order->is_cancelled)
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-red-100 text-red-600 border border-red-200">
                Отменен
            </span>
        @elseif($order->status)
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $statusColor }}">
                {{ $order->status->name }}
            </span>
        @else
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">Без статуса</span>
        @endif
        </div>

        <div class="flex items-center gap-2">
            <!-- Иконка непрочитанных сообщений в чате -->
            @if($hasUnreadChat)
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Есть непрочитанные сообщения">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
            @endif

            <!-- Стрелочка -->
            <svg class="w-4 h-4 transition-colors {{ $isCompleted ? 'text-gray-300' : ($isUrgentActive ? 'text-[#ff0080]' : 'text-gray-300 group-hover:text-[#ff0080]') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </div>
    </div>
</a>
