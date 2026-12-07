    <x-app-layout>
		<x-slot:title> {{ $title }} </x-slot>
		<section class="w-full h-[30vh] sm:h-[50vh] lg:h-[60vh] bg-[#fdeef1] bg-cover bg-center bg-no-repeat relative" style="background-image: url('{{ asset('images/hero.png') }}')">
			<a wire:navigate href="{{ route('allProducts') }}" class="bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-3 sm:px-5 text-sm sm:text-base text-white font-semibold absolute bottom-4 left-4 sm:bottom-8 sm:left-10 lg:left-40 flex items-center gap-2 hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
					<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
					<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
				</svg>
				Смотреть макеты
			</a>
		</section>
		<div>
			<div class="flex flex-wrap justify-between items-center gap-2 px-4 sm:px-6 lg:px-20 py-5">
				<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-xl sm:text-2xl mt-4">Свободная продажа</h1>
				<a wire:navigate href="{{ route('allProducts') }}" class="text-[#6aaeda] font-bold underlined hover:text-[#0f2a55] transition-all duration-200">Все макеты →</a>
			</div>
			<!--блок карточек--!>
			<livewire:ProductCatalog />
			<!--блок добавления макетов и категорий (для админа)--!>
			@auth
				@if(auth()->user()->status == 'admin')
					<div class="px-4 sm:px-6 lg:px-20">
						<div class="p-5 rounded-lg" style="background-image: url('{{ asset('images/form-bg.jpeg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;" class= "h-full bg-cover bg-center bg-no-repeat px-4 sm:px-6 lg:px-20 py-6 lg:py-10 rounded-lg shadow-[0_4px_20px_rgba(0,0,0,0.3)]">
							<livewire:addProduct />
							<livewire:addCategory />
						</div>
					</div>
				@endif
			@endauth
				
			<!--блок оформления заказа--!>
			<div class="flex flex-col md:flex-row items-stretch px-4 sm:px-6 lg:px-20 py-5 gap-4 md:gap-0">
				<img src="{{ asset('images/oxxy.jpeg') }}" class="w-full md:w-1/2 rounded-lg object-cover" loading="lazy">
				<div class="bg-[#fdedf0] w-full md:w-1/2 rounded-lg px-6 py-10 md:px-10 md:py-20 shadow-[0_4px_20px_rgba(0,0,0,0.3)]">
						<h3 class="font-daysOne font-bold italic text-[#0f2a55] text-2xl sm:text-3xl md:text-4xl transform -rotate-3">Не нашли подходящий </h3>
						<div class="flex mt-6 sm:mt-8 gap-2 items-end">
							<img src="{{ asset('images/sprayleft.png') }}" class="w-7 sm:w-10 transform -rotate-3" loading="lazy">
							<h3 class="font-daysOne font-bold italic text-[#0f2a55] text-2xl sm:text-3xl md:text-4xl transform -rotate-3">макет?</h3>
							<img src="{{ asset('images/sprayright.png') }}" class="w-7 sm:w-10 transform -rotate-3" loading="lazy">
						</div>
					<div class="flex flex-wrap gap-4 sm:gap-6 items-end">
						<p class="font-daysOne bold italic text-[#0f2a55] text-base sm:text-lg">Закажите индивидуальный дизайн под ваш торт!</p>
						<img src="{{ asset('images/heart.png') }}" class="w-28 sm:w-40 transform -rotate-3" loading="lazy">
					</div>
					<a wire:navigate href="{{ route('newOrder') }}" class="bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-4 sm:px-5 text-white font-semibold flex items-center gap-2 w-fit mt-6 sm:mt-8 hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200 text-base sm:text-xl lg:text-2xl">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
							<!-- Корпус карандаша (наклонен) -->
							<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
  
							<!-- Линия, разделяющая корпус и грифель -->
							<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487L19.5 7.125" />
  
							<!-- Линия "росчерка" (как будто карандаш только что написал) -->
							<path stroke-linecap="round" stroke-linejoin="round" d="M4 21C6 19 8 19 10 20" stroke-dasharray="2 3" />
						</svg>
						Заказать макет</a>
				</div>
			</div>
			<x-footer />
		</div>
	</x-app-layout>

