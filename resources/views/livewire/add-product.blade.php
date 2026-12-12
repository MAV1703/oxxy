<div class="px-0 sm:px-6 lg:px-20">
    <div class="flex flex-wrap gap-2 items-center">
        <img src="{{ asset('images/sprayleft.png') }}" class="w-6 sm:w-8 lg:w-10 transform -rotate-3" loading="lazy">
        <h2 class="transform -rotate-3 text-white bg-[#ff0080]/50 py-1.5 sm:py-2 px-3 sm:px-4 text-lg sm:text-2xl lg:text-3xl font-daysOne font-bold italic text-shadow-lg">Добавить новый макет</h2>
        <img src="{{ asset('images/sprayright.png') }}" class="w-6 sm:w-8 lg:w-10 transform -rotate-3" loading="lazy">
    </div>
    
    <form wire:submit="saveProduct" class="flex flex-col lg:flex-row gap-4">
        @csrf
        
        <!-- ЛЕВАЯ КОЛОНКА: Загрузка файлов -->
        <div class="w-full lg:w-1/2 bg-white rounded-lg p-6 mt-6 flex flex-col">
            <p class="font-daysOne text-[#0f2a55] text-sm mt-2">Заполните форму, чтобы добавить новый макет в каталог. После сохранения он станет доступным для покупателя</p>
            
            <label class="font-daysOne text-[#0f2a55] text-sm mt-6">Загрузите превью
                <div class="mt-2">
                    <livewire:dropzone wire:model="preview" wire:key="dropzone-preview" :rules="['image', 'mimes:png,jpeg', 'max:500000']" :multiple="true"/>	
                </div>
            </label>
            @error('preview') 
                <span class="text-[#ff0080] text-sm block mt-1">{{ $message }}</span> 
            @enderror

            <label class="font-daysOne text-[#0f2a55] text-sm mt-8">Загрузите файл макета
                <div class="mt-2">
                    <livewire:dropzone wire:model="file" wire:key="dropzone-file" :rules="['image', 'mimes:png,jpeg', 'max:500000']" :multiple="false"/>	
                </div>
            </label>
            @error('file') 
                <span class="text-[#ff0080] text-sm block mt-1">{{ $message }}</span> 
            @enderror
        </div>

        <!-- ПРАВАЯ КОЛОНКА: Поля данных -->
        <div class="w-full lg:w-1/2 bg-white rounded-lg p-6 mt-6 flex flex-col gap-6">
            
            <!-- Название -->
            <div>
                <label class="font-daysOne text-[#0f2a55] text-sm">Название макета
                    <input wire:model="name" class="mt-2 w-full rounded-lg border-[gray]/40 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" maxlength="100">
                </label>
                @error('name') 
                    <span class="text-[#ff0080] text-sm block mt-1">Укажите название макета</span> 
                @enderror
            </div>

            <!-- Цена -->
            <div>
                <label class="font-daysOne text-[#0f2a55] text-sm">Цена (₽)
                    <input wire:model="price" type="number" class="mt-2 w-full rounded-lg border-[gray]/40 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </label>
                @error('price') 
                    <span class="text-[#ff0080] text-sm block mt-1">Укажите стоимость в рублях</span> 
                @enderror
            </div>

            <!-- Категория (Кастомный селект с крестиками) -->
            <div class="flex flex-col gap-2" 
                 x-data="{ 
                     isOpen: false, 
                     selectedName: @js($categories->firstWhere('id', $category_id)?->name ?? 'Выберите категорию') 
                 }">
                <label class="font-daysOne text-[#0f2a55] text-sm">Категория</label>
                
                <div class="relative">
                    <!-- Кнопка открытия списка -->
                    <button type="button" 
                            @click="isOpen = !isOpen" 
                            @click.outside="isOpen = false"
                            class="w-full mt-2 text-left rounded-lg border border-[gray]/40 bg-white px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 flex justify-between items-center">
                        <span x-text="selectedName"></span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>

                    <!-- Выпадающий список -->
                    <div x-show="isOpen" 
                         x-cloak
                         class="absolute z-20 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                        @foreach($categories as $category)
                            <div wire:key="cat-{{ $category->id }}" class="flex justify-between items-center px-3 py-2 hover:bg-gray-50 transition-colors">
                                <!-- Клик по названию - выбирает категорию -->
                                <button type="button" 
                                        wire:click="$set('category_id', {{ $category->id }})"
                                        @click="selectedName = '{{ $category->name }}'; isOpen = false;"
                                        class="flex-1 text-left text-sm text-gray-700 hover:text-[#ff0080]">
                                    {{ $category->name }}
                                </button>
                                
                                <!-- Крестик - открывает модалку удаления -->
                                <button type="button" 
                                        wire:click="confirmDeleteCategory({{ $category->id }})"
                                        class="p-1 text-gray-300 hover:text-[#ff0080] transition-colors ml-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                @error('category_id') 
                    <span class="text-[#ff0080] text-sm block">{{ $message }}</span> 
                @enderror
                @if(session()->has('error'))
                    <span class="text-[#ff0080] text-sm block">{{ session('error') }}</span>
                @endif
            </div>

            <!-- Кнопка отправки -->
            <button type="submit" class="mt-2 flex items-center gap-2 text-white bg-[#ff0080] rounded-full py-2 px-4 font-semibold justify-center hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Добавить макет
            </button>
        </div>
    </form>

    <!-- Модалка удаления категории -->
    <div 
        x-data="{ open: @entangle('showDeleteModal') }" 
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
    >
        <div 
            @click.outside="open = false; $wire.set('showDeleteModal', false)"
            class="bg-white rounded-xl p-6 max-w-sm w-full mx-4 shadow-2xl"
        >
            <h3 class="font-daysOne text-[#0f2a55] text-xl font-bold">
                Удалить категорию?
            </h3>
            <p class="text-gray-500 mt-2 text-sm leading-relaxed">
                Вы действительно хотите удалить категорию «<span class="font-bold text-[#0f2a55]">{{ $categoryToDeleteName }}</span>»?<br>
                Макеты останутся в каталоге, но потеряют привязку.
            </p>

            <div class="flex gap-3 mt-6 justify-end">
                <button 
                    @click="open = false; $wire.set('showDeleteModal', false)"
                    class="px-5 py-2 rounded-full bg-gray-100 text-gray-600 font-semibold hover:bg-gray-200 transition-colors"
                >
                    Отмена
                </button>
                <button 
                    wire:click="deleteCategory"
                    class="px-5 py-2 rounded-full bg-[#ff0080] text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] transition-shadow"
                >
                    Да, удалить
                </button>
            </div>
        </div>
    </div>
</div>