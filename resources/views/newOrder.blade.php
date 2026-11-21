<x-app-layout>
	<x-slot:title> {{ $title }} </x-slot>

	<style>
		/* Принудительная сетка на случай, если Tailwind не собрался */
		@media (min-width: 1024px) {
			.order-layout-container {
				display: flex !important;
				flex-direction: row !important;
				gap: 2rem;
				align-items: stretch;
			}
			.order-form-col, .order-info-col {
				width: 50% !important;
			}
		}
		@media (max-width: 1023px) {
			.order-layout-container {
				display: flex !important;
				flex-direction: column !important;
				gap: 2rem;
			}
			.order-form-col, .order-info-col {
				width: 100% !important;
			}
		}
	</style>

	<section class="w-full h-[40vh] lg:h-[60vh] bg-cover bg-center relative" style="background-image: url('{{ asset('images/neworder_hero.jpeg') }}')">
		<a wire:navigate href="{{ route('allProducts') }}" class="bg-[#ff0080] rounded-full py-2 px-4 text-white font-semibold absolute bottom-6 left-6 lg:bottom-10 lg:left-20 flex items-center gap-2 hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
			<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 lg:w-6 lg:h-6">
				<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
				<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
			</svg>
			Смотреть макеты
		</a>
	</section>

	<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-xl lg:text-2xl my-6 mx-6 lg:mx-20">Закажите индивидуальный макет для ваших сладких шедевров!</h1>

	<div class="mx-4 lg:mx-20 py-8 lg:py-10 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.3)] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/form-bg.jpeg') }}');">
		
		<!-- Сетка: форма слева, инфо справа -->
		<div class="order-layout-container px-4 lg:px-10 flex flex-row">
			<!-- ЛЕВАЯ ЧАСТЬ: Форма -->
				<livewire:newOrderForm>
			<!-- ПРАВАЯ ЧАСТЬ: Информационный блок -->
			<div class="order-info-col bg-white/60 backdrop-blur-md rounded-2xl shadow-sm border border-white/50 px-6 py-8 lg:px-10 lg:py-8 flex flex-col">
				<div class="flex flex-col items-center mb-6">
					<div class="flex gap-2 items-center justify-center">
						<h3 class="font-daysOne italic text-[#0f2a55] font-[900] text-2xl transform -rotate-3">Как оформить заказ</h3>
						<img class="w-8" src="{{ asset('images/sprayright.png') }}" alt="spray">
					</div>
					<div class="flex justify-end w-full mt-2">
						<img class="w-14" src="{{ asset('images/heart.png' )}}" alt="heart">
					</div>
				</div>

				<div class="flex flex-col gap-6">
					<div class="flex gap-4 items-start">
						<div class="flex justify-center items-center rounded-full p-3 lg:p-4 bg-[#ff0080] text-white shadow-md">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/><line x1="8" y1="9" x2="10" y2="9"/></svg>
						</div>
						<div class="flex flex-col justify-center items-center">
							<div class="flex justify-center items-center rounded-full w-6 h-6 p-2 bg-[#ff0080]/50 text-white text-xs font-bold"><p>1</p></div>
							<div class="flex justify-center bg-gray-300 w-[1px] h-full min-h-[30px] mt-2"></div>
						</div>
						<p class="font-daysOne text-[#0f2a55] text-base lg:text-lg pt-2">Заполните форму</p>
					</div>
					
					<div class="flex gap-4 items-start">
						<div class="flex justify-center items-center rounded-full p-3 lg:p-4 bg-[#3fb44f] text-white shadow-md">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
						</div>
						<div class="flex flex-col justify-center items-center">
							<div class="flex justify-center items-center rounded-full w-6 h-6 p-2 bg-[#3fb44f]/50 text-white text-xs font-bold"><p>2</p></div>
							<div class="flex justify-center bg-gray-300 w-[1px] h-full min-h-[30px] mt-2"></div>
						</div>
						<p class="font-daysOne text-[#0f2a55] text-base lg:text-lg pt-2">Я проверю и напишу цену</p>
					</div>
					
					<div class="flex gap-4 items-start">
						<div class="flex justify-center items-center rounded-full p-3 lg:p-4 bg-[#ff0080] text-white shadow-md">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						</div>
						<div class="flex flex-col justify-center items-center">
							<div class="flex justify-center items-center rounded-full w-6 h-6 p-2 bg-[#ff0080]/50 text-white text-xs font-bold"><p>3</p></div>
						</div>
						<p class="font-daysOne text-[#0f2a55] text-base lg:text-lg pt-2">Согласуем и начнём</p>
					</div>
				</div>

				<div class="mt-8 lg:mt-10 w-full max-w-sm mx-auto lg:mx-0">
					<div class="bg-[#e64286] inline-block transform -rotate-2 px-4 py-1.5 mb-5 rounded-sm shadow-sm">
						<h3 class="text-white font-extrabold text-sm lg:text-base tracking-wide uppercase" style="font-family: 'Comic Sans MS', 'Segoe UI', cursive, sans-serif;">
							Цены на макеты:
						</h3>
					</div>

					<ul class="flex flex-col gap-3 font-semibold text-sm lg:text-[15px]">
						<li class="flex items-baseline w-full">
							<img src="{{ asset('images/piece.png') }}" alt="..." class="w-5 h-5 shrink-0 object-contain mr-2.5">
							<span class="shrink-0 text-[#0f2a55]">Простые</span>
							<span class="flex-grow border-b-2 border-dotted border-[#0f2a55]/30 mx-2 relative top-[-2px]"></span>
							<span class="shrink-0 text-[#e64286] font-bold">100 р.</span>
						</li>
						<li class="flex items-baseline w-full">
							<img src="{{ asset('images/piece.png') }}" alt="..." class="w-5 h-5 shrink-0 object-contain mr-2.5">
							<span class="shrink-0 text-[#0f2a55]">Сложные</span>
							<span class="flex-grow border-b-2 border-dotted border-[#0f2a55]/30 mx-2 relative top-[-2px]"></span>
							<span class="shrink-0 text-[#e64286] font-bold">150 р.</span>
						</li>
						<li class="flex items-baseline w-full">
							<img src="{{ asset('images/piece.png') }}" alt="..." class="w-5 h-5 shrink-0 object-contain mr-2.5">
							<span class="shrink-0 text-[#0f2a55]">По образцу</span>
							<span class="flex-grow border-b-2 border-dotted border-[#0f2a55]/30 mx-2 relative top-[-2px]"></span>
							<span class="shrink-0 text-[#e64286] font-bold">от 200 р.</span>
						</li>
						<li class="flex items-baseline w-full">
							<img src="{{ asset('images/piece.png') }}" alt="..." class="w-5 h-5 shrink-0 object-contain mr-2.5">
							<span class="shrink-0 text-[#0f2a55]">Срочно</span>
							<span class="flex-grow border-b-2 border-dotted border-[#0f2a55]/30 mx-2 relative top-[-2px]"></span>
							<span class="shrink-0 text-[#e64286] font-bold">+100 р.</span>
						</li>
						<li class="flex items-center w-full">
							<img src="{{ asset('images/piece.png') }}" alt="Арбуз" class="w-5 h-5 shrink-0 object-contain mr-2.5 mt-0.5">
							<span class="shrink-0 leading-tight max-w-[120px] text-[#0f2a55]">Оформление по мультфильмам/играм</span>
							<span class="flex-grow border-b-2 border-dotted border-[#0f2a55]/30 mx-2 relative top-[-6px]"></span>
							<span class="shrink-0 text-[#e64286] font-bold">от 200 р.</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<x-footer />
</x-app-layout>