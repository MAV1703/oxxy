<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 md:p-8" 
     x-data="{ showFullInfo: false }" 
     wire:poll.5s="loadOrder"> <!-- Автообновление каждые 5 сек -->

    <!-- Приветственный алерт для клиента после оформления заказа -->
    @if(request('welcome') && (!auth()->check() || auth()->user()->status !== 'admin'))
        <div class="mb-6 bg-[#ff0080]/10 border border-[#ff0080]/40 rounded-xl px-5 py-4">
            <p class="font-daysOne font-bold text-[#0f2a55] mb-1">Заказ успешно оформлен!</p>
            <p class="font-daysOne text-sm text-gray-600">Не закрывайте эту вкладку — здесь вы будете отслеживать статус вашего заказа.</p>
        </div>
    @endif

    @if(session('payment_error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl px-5 py-4">
            <p class="font-daysOne text-sm text-red-600">{{ session('payment_error') }}</p>
        </div>
    @endif

    <!-- Кнопка Назад (только для Админа) -->
    @if(auth()->check() && auth()->user()->status === 'admin')
        <a href="{{ route('orders') }}" class="inline-flex items-center gap-2 text-[#0f2a55] hover:text-[#ff0080] font-daysOne font-bold mb-6 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Назад к списку
        </a>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
        
        <!-- ЛЕВАЯ ЧАСТЬ: Карусель картинок -->
        <div>
            <h3 class="font-daysOne text-lg sm:text-xl text-[#0f2a55] font-bold mb-4">Прикрепленные файлы</h3>
            
            @php
                $slides = [];
                if (!empty($order->files)) {
                    $slides = is_array($order->files) ? $order->files : [$order->files];
                }
            @endphp

            @if(count($slides) > 0)
                <div x-data="{ 
                        activeSlide: 0, 
                        slides: {{ json_encode($slides) }} 
                    }" 
                    class="relative w-full overflow-hidden rounded-xl bg-gray-100 aspect-square lg:aspect-[4/3] border border-gray-200"
                >
                    <template x-for="(slide, index) in slides" :key="index">
                        <img 
                            x-show="activeSlide === index" 
                            :src="'/storage/' + slide" 
                            alt="Файл заказа" 
                            loading="lazy"
                            class="w-full h-full object-contain bg-gray-50 transition-opacity duration-300"
                        >
                    </template>

                    <template x-if="slides.length > 1">
                        <div>
                            <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1" class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/40 text-white rounded-full p-2 hover:bg-black/60 transition"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg></button>
                            <button @click="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1" class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/40 text-white rounded-full p-2 hover:bg-black/60 transition"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg></button>
                            <div class="absolute bottom-3 left-0 right-0 flex justify-center gap-1.5">
                                <template x-for="(slide, index) in slides" :key="index">
                                    <button @click="activeSlide = index" class="w-2.5 h-2.5 rounded-full transition-colors duration-200" :class="activeSlide === index ? 'bg-[#ff0080]' : 'bg-white/60 hover:bg-white'"></button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            @else
                <div class="w-full h-64 lg:h-80 bg-gray-50 rounded-xl border border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 font-daysOne">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 mb-2 text-gray-300">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    Файлы не прикреплены
                </div>
            @endif
        </div>

        <!-- ПРАВАЯ ЧАСТЬ: Информация о заказе -->
        <div class="flex flex-col gap-6">
            <div>
                <h3 class="font-daysOne text-lg sm:text-xl text-[#0f2a55] font-bold mb-4">Информация о заказе</h3>
                
                <div class="bg-gray-50 rounded-xl p-5 grid grid-cols-1 gap-3 text-sm">
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Клиент:</span>
                        <span class="font-bold text-[#0f2a55]">{{ $order->user_name ?? 'Гость' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Телефон:</span>
                        <span class="font-bold text-[#0f2a55]">{{ $order->user_phone ?? 'Не указан' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Размер:</span>
                        <span class="font-bold text-[#0f2a55]">{{ \Illuminate\Support\Str::limit($order->size, 30) }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Срок изготовления:</span>
                        <span class="font-bold text-[#0f2a55]">{{ $order->date ? \Carbon\Carbon::parse($order->date)->format('d.m.Y') : 'Не указан' }}</span>
                    </div>
                    
                    @if($order->price)
                        <div class="flex justify-between border-b border-gray-200 pb-2">
                            <span class="text-gray-500">Стоимость:</span>
                            <span class="font-bold text-[#0f2a55]">{{ number_format($order->price, 2, ',', ' ') }} ₽</span>
                        </div>
                    @endif

                    <div class="flex justify-between items-center pt-1">
                        <span class="text-gray-500">Статус:</span>
                        @if($order->is_cancelled)
                            <span class="font-bold px-3 py-1 rounded-full text-xs bg-red-100 text-red-600 border border-red-200">
                                Отменен
                            </span>
                        @elseif($order->status)
                            <span class="font-bold px-3 py-1 rounded-full text-xs {{ $order->status->color }}">
                                {{ $order->status->name }}
                            </span>
                        @else
                            <span class="font-bold px-3 py-1 rounded-full text-xs bg-gray-200 text-gray-600">Без статуса</span>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <h4 class="font-daysOne text-[#0f2a55] font-bold mb-2">Описание / ТЗ:</h4>
                <div class="bg-white border border-gray-200 rounded-xl p-4 text-gray-700 text-sm min-h-[120px] leading-relaxed">
                    {!! nl2br(e(\Illuminate\Support\Str::limit($order->description, 150))) !!}
                </div>
                <div class="mt-2 flex justify-end">
                    <button @click="showFullInfo = true" class="text-[#ff0080] text-sm font-semibold hover:underline">
                        Подробная информация
                    </button>
                </div>
            </div>
            
            <!-- Блок управления (для админа и клиента-владельца заказа) -->
            @if(auth()->check())
                @php $isAdmin = auth()->user()->status === 'admin'; @endphp
                <div class="mt-2 flex flex-wrap gap-3 items-center">

                    <!-- Кнопки отмены / возврата (одинаково для админа и клиента) -->
                    @if($order->is_cancelled)
                        <button wire:click="restoreOrder" class="bg-[#0f2a55] text-white font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full hover:shadow-[0_0_20px_rgba(15,42,85,0.4)] transition-all">
                            Вернуть в работу
                        </button>
                    @else
                        <button wire:click="cancelOrder" class="bg-[#ff0080] text-white font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full hover:shadow-[0_0_20px_rgba(255,0,128,0.4)] transition-all">
                            Отменить заказ
                        </button>
                    @endif

                    @if($isAdmin)
                        <!-- Кнопки цены и счета: только для заказов в статусе "Принят" (status_id = 1), скрываем если заказ отменен -->
                        @if(!$order->is_cancelled && $order->status_id == 1)
                            <!-- Установить цену: доступна всегда, даже если цена уже задана (на случай ошибки) -->
                            <button wire:click="openPriceModal" class="bg-[#ff0080] text-white font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full hover:shadow-[0_0_20px_rgba(255,0,128,0.4)] transition-all">
                                Установить цену
                            </button>

                            <!-- Выставить счет: доступна только если цена есть -->
                            <button wire:click="issueInvoice" class="border-2 border-[#ff0080] text-[#ff0080] font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full transition-all
                                {{ $order->price ? 'hover:bg-pink-50 cursor-pointer' : 'opacity-50 cursor-not-allowed' }}"
                                {{ !$order->price ? 'disabled' : '' }}>
                                Выставить счет
                            </button>
                        @endif
                    @else
                        <!-- Кнопки клиента: оплата (status_id = 2) -->
                        @if(!$order->is_cancelled && $order->status_id == 2)
                            @if($order->price)
                                <a href="{{ route('payment.order.checkout', $order->token) }}"
                                   class="bg-[#ff0080] text-white font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full hover:shadow-[0_0_20px_rgba(255,0,128,0.4)] transition-all inline-flex items-center">
                                    Оплатить
                                </a>
                            @else
                                <button disabled class="bg-gray-300 text-gray-500 font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full cursor-not-allowed">
                                    Оплатить
                                </button>
                            @endif
                            <span class="text-sm text-gray-400">не получается оплатить?</span>
                        @endif

                        <!-- Кнопки клиента: результат (status_id = 4) -->
                        @if(!$order->is_cancelled && $order->status_id == 4 && $order->result_file)
                            <a href="{{ '/storage/'.$order->result_file }}" download
                               class="bg-[#0f2a55] text-white font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full hover:shadow-[0_0_20px_rgba(15,42,85,0.4)] transition-all inline-flex items-center">
                                Скачать макет
                            </a>
                        @endif
                    @endif

                </div>

                <!-- Действия клиента по результату: отдельный смысловой блок (status_id = 4) -->
                @if(!$isAdmin && !$order->is_cancelled && $order->status_id == 4)
                    <div class="mt-3 flex items-center gap-3 border border-gray-200 bg-white rounded-xl px-4 py-3">
                        <button wire:click="acceptResult"
                            class="inline-flex items-center gap-1.5 bg-green-600 text-white text-sm font-bold px-4 py-2 rounded-full hover:bg-green-700 hover:shadow-[0_0_15px_rgba(22,163,74,0.4)] transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Принять результат
                        </button>
                        <button wire:click="returnToWork"
                            class="inline-flex items-center gap-1.5 border-2 border-[#ff0080] text-[#ff0080] text-sm font-bold px-4 py-2 rounded-full hover:bg-pink-50 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                            Вернуть в работу
                        </button>
                    </div>
                @endif

                <!-- Форма отправки результата на согласование (только для заказов "В работе", status_id = 3, только админ) -->
                @if($isAdmin && $order->status_id == 3 && !$order->is_cancelled)
                    <form wire:submit="submitResult" class="mt-4 bg-gray-50 rounded-xl p-5 border border-gray-200">
                        <h4 class="font-daysOne text-[#0f2a55] font-bold mb-3">Результат работы</h4>

                        @if($order->result_file)
                            <a href="{{ '/storage/'.$order->result_file }}" target="_blank"
                               class="inline-flex items-center gap-2 text-sm text-[#0f2a55] hover:text-[#ff0080] font-semibold mb-3 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                Текущий файл: {{ basename($order->result_file) }}
                            </a>
                        @endif

                        <livewire:dropzone wire:model="resultFile" wire:key="dropzone-result-{{ $order->id }}"
                            :rules="['extensions:jpg,jpeg,png,zip,rar,7z', 'max:500000']" :multiple="false"/>

                        @error('resultFile')
                            <span class="text-red-500 text-xs block mt-2">{{ $message }}</span>
                        @enderror

                        <button type="submit"
                            class="mt-4 bg-[#ff0080] text-white font-bold px-4 py-2 sm:px-6 sm:py-2.5 rounded-full hover:shadow-[0_0_20px_rgba(255,0,128,0.4)] transition-all">
                            Отправить на согласование
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <!-- Чат по заказу (только для участников беседы) -->
    @if($chatConversation)
        <div class="mt-6 sm:mt-8 bg-white rounded-xl shadow-sm border border-gray-100 p-3 sm:p-5">
            <h3 class="font-daysOne text-lg sm:text-xl text-[#0f2a55] font-bold mb-3 sm:mb-4 px-1 sm:px-2">Переписка по заказу</h3>
            <div class="h-[60vh] min-h-[400px] sm:h-[500px] lg:h-[600px]">
                <livewire:chat-box :conversation="$chatConversation" :key="'chat-' . $chatConversation->id" />
            </div>
        </div>
    @endif

    <!-- МОДАЛКА УСТАНОВКИ ЦЕНЫ -->
    <div x-show="$wire.showPriceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div @click.outside="$wire.set('showPriceModal', false)" class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-2xl">
            <h3 class="font-daysOne text-xl text-[#0f2a55] font-bold mb-4">Установить цену</h3>
            
            <form wire:submit="savePrice">
                <label class="block text-sm font-medium text-gray-700 mb-1">Стоимость (₽)</label>
                <input type="number" wire:model="priceInput" class="w-full rounded-lg border-gray-300 focus:ring-[#ff0080] focus:border-[#ff0080] mb-4" required>
                @error('priceInput') <span class="text-red-500 text-xs block mb-2">{{ $message }}</span> @enderror

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" @click="$wire.set('showPriceModal', false)" class="px-5 py-2 rounded-full bg-gray-100 text-gray-600 font-semibold hover:bg-gray-200">Отмена</button>
                    <button type="submit" class="px-5 py-2 rounded-full bg-[#ff0080] text-white font-semibold hover:shadow-lg">Утвердить</button>
                </div>
            </form>
        </div>
    </div>

    <!-- МОДАЛЬНОЕ ОКНО: Полная информация -->
    <div x-show="showFullInfo" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div @click.outside="showFullInfo = false" class="bg-white rounded-2xl w-full max-w-3xl max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50">
                <h3 class="font-daysOne text-xl text-[#0f2a55] font-bold">Подробная информация о заказе</h3>
                <button @click="showFullInfo = false" class="text-gray-400 hover:text-[#ff0080] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex-1 flex flex-col gap-5">
                <div>
                    <span class="block text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Клиент</span>
                    <p class="font-bold text-[#0f2a55]">{{ $order->user_name }} ({{ $order->user_phone }})</p>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Размер</span>
                    <p class="text-gray-800">{{ $order->size ?? 'Не указан' }}</p>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Срок изготовления</span>
                    <p class="text-gray-800">{{ $order->date ? \Carbon\Carbon::parse($order->date)->format('d.m.Y') : 'Не указан' }}</p>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Полное ТЗ</span>
                    <div class="bg-gray-50 rounded-lg p-4 text-gray-700 text-sm leading-relaxed whitespace-pre-wrap">{{ $order->description ?? 'Описание отсутствует' }}</div>
                </div>
            </div>
            
            <div class="p-4 border-t border-gray-100 bg-gray-50 flex justify-end">
                <button @click="showFullInfo = false" class="bg-[#0f2a55] text-white font-bold px-6 py-2 rounded-full hover:bg-gray-800 transition-colors">Закрыть</button>
            </div>
        </div>
    </div>
</div>