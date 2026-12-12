<x-app-layout>
	<x-slot:title> {{ $title }} </x-slot>
	<div class="min-h-[60vh] flex items-center justify-center px-4 py-10">
		<div class="bg-white rounded-lg shadow-[0_4px_20px_rgba(0,0,0,0.15)] max-w-md w-full p-8 text-center">
			@if($error)
				<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-2xl sm:text-3xl">Ошибка оплаты</h1>
				<p class="text-gray-600 mt-4">{{ $error }}</p>
			@elseif($status === 'succeeded')
				<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-2xl sm:text-3xl">Оплата прошла успешно!</h1>
				<p class="text-gray-600 mt-4">Спасибо за покупку! Макет скоро будет доступен.</p>
				@if($payment)
					<p class="font-daysOne text-[#0f2a55] mt-4">Сумма: {{ $payment['amount']['value'] ?? '' }} {{ $payment['amount']['currency'] ?? 'RUB' }}</p>
				@endif
			@elseif($status === 'canceled')
				<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-2xl sm:text-3xl">Оплата отменена</h1>
				<p class="text-gray-600 mt-4">Платёж был отменён. Вы можете попробовать ещё раз.</p>
			@elseif(in_array($status, ['pending', 'waiting_for_capture']))
				<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-2xl sm:text-3xl">Платёж обрабатывается</h1>
				<p class="text-gray-600 mt-4">Подтверждение оплаты может занять некоторое время.</p>
			@else
				<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-2xl sm:text-3xl">Статус платежа неизвестен</h1>
				<p class="text-gray-600 mt-4">Не удалось получить информацию о платеже. Если вы уже оплатили счёт — свяжитесь с нами.</p>
			@endif
			<a href="{{ route('allProducts') }}" class="inline-block mt-8 bg-[#ff0080] rounded-full py-2 px-6 text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
				В каталог
			</a>
		</div>
	</div>
	<x-footer />
</x-app-layout>
