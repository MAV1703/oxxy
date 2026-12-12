<div>
    @if($latestProducts)
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 px-4 sm:px-6 lg:px-10 py-5">
			@foreach ($latestProducts as $product)
				<div wire:key="product-{{ $product->id }}" class="rounded-lg border border-[gray]/20 mt-10">
					<div 
						x-data="{ 
							activeSlide: 0, 
							slides: {{ json_encode($product->preview_path ?? []) }}
						}" 
						class="relative w-full overflow-hidden rounded-t-lg bg-gray-100"
					>
						<!-- Сами картинки -->
						<template x-for="(slide, index) in slides" :key="index">
							<img 
								x-show="activeSlide === index" 
								:src="'/storage/' + slide" 
								alt="{{ $product->name }}" 
								loading="lazy"
								class="w-full aspect-square object-contain transition-opacity duration-300"
							>
						</template>

						<!-- Если картинок больше одной, показываем кнопки навигации -->
						<template x-if="slides.length > 1">
							<div>
								<!-- Стрелка влево -->
								<button 
									@click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1"
									class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/40 text-white rounded-full p-2 hover:bg-black/60 transition"
								>
									<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
										<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
									</svg>
								</button>
								<!-- Стрелка вправо -->
								<button 
									@click="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1"
									class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/40 text-white rounded-full p-2 hover:bg-black/60 transition"
								>
									<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
										<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
									</svg>
								</button>
								<!-- Точки-индикаторы -->
								<div class="absolute bottom-2 left-0 right-0 flex justify-center gap-1.5">
									<template x-for="(slide, index) in slides" :key="index">
										<button 
											@click="activeSlide = index"
											class="w-2 h-2 rounded-full transition-colors duration-200"
											:class="activeSlide === index ? 'bg-[#ff0080]' : 'bg-white/60 hover:bg-white'"
										></button>
									</template>
								</div>
							</div>
						</template>
					</div>
					<div class="flex flex-wrap gap-2 px-4 sm:px-12 py-4 justify-between">
						<div>
							<p class="font-daysOne text-[#0f2a55]">{{ $product->name }}</p>
							<p class="font-daysOne semibold text-[#0f2a55] mt-2">{{ $product->price }} р.</p>
						</div>
						<div>
						@auth
							@if(auth()->user()->status == 'admin')
								<div class="flex flex-col gap-2">
									<button 
										x-data 
										@click="$dispatch('open-delete-modal', { id: {{ $product->id }}, name: '{{ $product->name }}' })"
										class="flex gap-2 items-center bg-[#ff0080] rounded-full py-1.5 px-3 sm:py-2 sm:px-4 text-white font-semibold text-sm sm:text-base hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200"
										>
										<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 sm:w-6 sm:h-6">
											<path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
										</svg>
										Удалить
									</button>
									<button 
										x-data 
										@click="$dispatch('open-edit-modal', { 
											id: {{ $product->id }}, 
											name: '{{ addslashes($product->name) }}', 
											price: {{ $product->price }}, 
											category_id: {{ $product->category_id }} 
										})"
										class="flex gap-2 items-center bg-[#0f2a55] rounded-full py-1.5 px-3 sm:py-2 sm:px-4 text-white font-semibold text-sm sm:text-base hover:shadow-[0_0_20px_rgba(15,42,85,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200"
									>
										<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 sm:w-6 sm:h-6">
											<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
										</svg>
										Изменить
									</button>
								</div>
							@else
								@if(in_array($product->id, $purchasedProductIds))
									<a href="{{ route('product.download', $product) }}" class="flex gap-2 items-center bg-[#0f2a55] rounded-full py-2 px-4 text-white font-semibold hover:shadow-[0_0_20px_rgba(15,42,85,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
									<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
										<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
									</svg>
									Скачать
								</a>
								@else
									<a href="{{ route('payment.checkout', $product) }}" class="flex gap-2 items-center bg-[#ff0080] rounded-full py-2 px-4 text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
									<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
										<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
									</svg>
									Купить
								</a>
								@endif
							@endif
						@endauth
						@guest
							<a href="{{ route('payment.checkout', $product) }}" class="flex gap-2 items-center bg-[#ff0080] rounded-full py-2 px-4 text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
								<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
									<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
								</svg>
								Купить
							</a>
						@endguest
						</div>
					</div>
				</div>
			@endforeach
		</div>
	@endif
	<!-- Модалка удаления --!>
	<div 
		x-data="{ 
			open: false, 
			productId: null, 
			productName: '',
		}"
		@open-delete-modal.window="open = true; productId = $event.detail.id; productName = $event.detail.name"
		x-show="open"
		x-cloak
		class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>	
		<div 
			@click.outside="open = false"
			class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-2xl"
		>
			<h3 class="font-daysOne text-[#0f2a55] text-xl font-bold">
				Хотите удалить макет?
			</h3>
			<p class="text-gray-600 mt-2">
				«<span x-text="productName"></span>» будет удалён безвозвратно.
			</p>

			<div class="flex gap-3 mt-6 justify-end">
				<button 
					@click="open = false"
					class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 font-semibold hover:bg-gray-300 transition-colors"
				>
					Нет
				</button>
				<button 
					@click="$wire.deleteProduct(productId); open = false"
					class="px-4 py-2 rounded-full bg-[#ff0080] text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] transition-shadow"
				>
					Да, удалить
				</button>
			</div>
		</div>
	</div>
	<!-- Модалка редактирования --!>
	<div 
		x-data="{ 
			open: false, 
			productId: null, 
			name: '',
			price: '',
			category_id: null,
		}"
		@open-edit-modal.window="
			open = true; 
			productId = $event.detail.id; 
			name = $event.detail.name; 
			price = $event.detail.price; 
			category_id = $event.detail.category_id;
		"
		x-show="open"
		x-cloak
		class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>	
		<div 
			@click.outside="open = false"
			class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-2xl"
		>
			<h3 class="font-daysOne text-[#0f2a55] text-xl font-bold">
				Изменить макет
			</h3>

			<div class="mt-4 flex flex-col gap-4">
				<label class="font-daysOne text-[#0f2a55] text-sm">
					Название
					<input 
						x-model="name"
						type="text"
						class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080]"
					>
				</label>

				<label class="font-daysOne text-[#0f2a55] text-sm">
					Цена (₽)
					<input 
						x-model="price"
						type="number"
						class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080]"
					>
				</label>

				<label class="font-daysOne text-[#0f2a55] text-sm">
					Категория
					<select 
						x-model="category_id"
						class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080]"
					>
						@foreach($categories as $category)
							<option value="{{ $category->id }}">{{ $category->name }}</option>
						@endforeach
					</select>
				</label>
			</div>

			<div class="flex gap-3 mt-6 justify-end">
				<button 
					@click="open = false"
					class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 font-semibold hover:bg-gray-300 transition-colors"
				>
					Отмена
				</button>
				<button 
					@click="$wire.updateProduct(productId, name, price, category_id); open = false"
					class="px-4 py-2 rounded-full bg-[#ff0080] text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] transition-shadow"
				>
					Сохранить
				</button>
			</div>
		</div>
	</div>
</div>
