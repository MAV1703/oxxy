<x-app-layout>
	<x-slot:title> {{ $title }} </x-slot>
    <div class="min-h-screen flex flex-col" style="background-image: url('{{ asset('images/form-bg.jpeg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">  
        <!-- Основной контент -->
        <main class="flex-1 container mx-auto px-4 py-6 md:px-6 md:py-8 xl:px-4 xl:py-8">
            <div class="flex flex-col md:flex-row gap-4 md:gap-6 items-start">
                
                <!-- Левая колонка: Список заказов -->
                <!-- Добавил sticky, чтобы при скролле правой части список оставался на виду -->
                <div class="w-full md:w-1/3 lg:w-1/4 md:sticky md:top-6 bg-white rounded-xl shadow-sm border border-gray-100 p-3 sm:p-4 lg:p-3 xl:p-4">
                    <h2 class="text-lg md:text-xl font-daysOne text-[#0f2a55] mb-3 md:mb-4 pb-2 border-b border-gray-100">
                        Все заказы
                    </h2>
                    
                    <!-- Вызов компонента списка заказов -->
                    <livewire:orderlist />
                </div>

                <!-- Правая колонка (пока пустая заглушка для порядка) -->
                <div class="flex-1 hidden md:flex items-center justify-center min-h-[500px] text-gray-400 font-daysOne bg-white rounded-xl border border-dashed border-gray-200">
                    <p>Выберите заказ из списка, чтобы просмотреть детали</p>
                </div>

            </div>
        </main>

        <!-- Футер -->
        <x-footer />
    </div>
</x-app-layout>