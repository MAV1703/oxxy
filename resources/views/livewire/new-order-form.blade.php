<div class="p-4 sm:p-6 lg:p-8 bg-white/60 backdrop-blur-md rounded-2xl shadow-sm border border-white/50">
	<form wire:submit="saveOrder" class="flex flex-col gap-5" x-data="{ agreePrivacy: $wire.entangle('agreePrivacy'), agreeOffer: $wire.entangle('agreeOffer') }">
		<!-- 1 РЯД: Имя и Телефон -->
		<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
			<div>
				<div class="relative">
					<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
						<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
					</div>
					<input wire:model="userName" type="text" placeholder="Имя" class="w-full pl-10 pr-4 py-3 text-sm mt-2 rounded-lg border border-gray-400/40 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080] bg-white/90 text-gray-800 placeholder-gray-400">
				</div>
				@error('userName') 
					<span class="text-[#ff0080] text-xs font-medium mt-1 block">{{ $message }}</span> 
				@enderror
			</div>

			<div>
				<div class="relative">
					<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
						<svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
					</div>
					<input wire:model="phone" type="tel" placeholder="Телефон" class="w-full pl-10 pr-4 py-3 text-sm mt-2 rounded-lg border border-gray-400/40 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080] bg-white/90 text-gray-800 placeholder-gray-400">
				</div>
				@error('phone') 
					<span class="text-[#ff0080] text-xs font-medium mt-1 block">{{ $message }}</span> 
				@enderror
			</div>
		</div>
		<!-- 2 РЯД: Размер (текстовый инпут на всю ширину) -->
		<div>
			<div class="relative">
				<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
					<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg>
				</div>
				<input wire:model="size" type="text" placeholder="Размер" class="w-full pl-10 pr-4 py-3 text-sm mt-2 rounded-lg border border-gray-400/40 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080] bg-white/90 text-gray-800 placeholder-gray-400">
			</div>
			@error('size') 
				<span class="text-[#ff0080] text-xs font-medium mt-1 block">{{ $message }}</span> 
			@enderror
		</div>

		<!-- 3 РЯД: Дата и Срочно -->
		<div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start"> <!-- поменял items-center на items-start, чтобы ошибка не ломала чекбокс -->
			<div>
				<div class="relative bg-blue-50/70 rounded-lg">
					<!-- Текстовый инпут с маской -->
					<input wire:model="date" type="text" 
						x-init="IMask($el, { mask: '00.00.0000' })" 
						placeholder="дд.мм.гггг" 
						class="w-full pl-10 pr-10 py-3 text-sm mt-2 rounded-lg border border-gray-400/40 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080] bg-transparent text-gray-800 placeholder-gray-500">

					<!-- Иконка календаря справа (кликабельная) -->
					<div class="absolute inset-y-0 right-0 pr-3.5 flex items-center cursor-pointer text-[#59a8d6] hover:text-[#ff0080] transition-colors" 
						onclick="document.getElementById('hidden-date-picker').showPicker()">
						<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
						</svg>
					</div>

					<!-- Скрытый нативный инпут для вызова календаря -->
					<input type="date" 
						id="hidden-date-picker" 
						class="absolute bottom-0 right-0 opacity-0 pointer-events-none" 
						tabindex="-1"
						onchange="
							if(this.value) {
								let parts = this.value.split('-');
								let formatted = parts[2] + '.' + parts[1] + '.' + parts[0];
								// Находим текстовый инпут и обновляем его значение (через Livewire)
								let textInput = this.previousElementSibling.previousElementSibling;
								textInput.value = formatted;
								textInput.dispatchEvent(new Event('input', { bubbles: true }));
							}
						">
				</div>
				@error('date') 
					<span class="text-[#ff0080] text-xs font-medium mt-1 block">{{ $message }}</span> 
				@enderror
			</div>

			<label class="flex items-center gap-3 cursor-pointer mt-2 ml-2 group">
				<div class="relative flex items-center justify-center w-6 h-6 shrink-0 rounded-md border-2 border-[#ff0080] group-hover:bg-pink-100 transition-colors bg-white/80">
					<!-- Скрытый инпут (peer) -->
					<input wire:model="isUrgently" type="checkbox" class="peer sr-only">
        
					<!-- SVG-галочка, которая появляется при клике (peer-checked:opacity-100) -->
					<svg class="w-4 h-4 text-[#ff0080] opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
					</svg>
				</div>
				<span class="text-sm font-medium text-gray-700">Срочно <span class="text-[#ff0080]">(+100 р.)</span></span>
			</label>
		</div>

		<!-- 4 РЯД: Детали макета -->
		<div>
			<div class="relative">
				<div class="absolute top-4 left-3.5 pointer-events-none">
					<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
				</div>
				<textarea wire:model="description" rows="4" placeholder="Текст, цвет и шрифт надписи, чем дополнить макет, если останется место" class="w-full pl-10 pr-4 py-3 text-sm mt-2 rounded-lg border border-gray-400/40 focus:outline-none focus:ring-1 focus:ring-[#ff0080] focus:border-[#ff0080] bg-white/90 text-gray-800 placeholder-gray-400 resize-none"></textarea>
			</div>
			@error('description') 
				<span class="text-[#ff0080] text-xs font-medium mt-1 block">{{ $message }}</span> 
			@enderror
		</div>

		<!-- 5 РЯД: Дропзона (ОБЕРНУТА В КРАСИВУЮ РАМКУ) -->
		<div class="w-full mt-2">
			<div class="bg-white/60 rounded-xl p-4 transition-colors">
				<!-- Твой компонент Livewire -->
				<livewire:dropzone wire:model="files" :rules="['image', 'mimes:png,jpeg', 'max:10420']" :multiple="true"/>
			</div>
			@error('files.*') 
				<span class="text-[#ff0080] text-xs font-medium mt-1 block">{{ $message }}</span> 
			@enderror
		</div>

		<!-- 6 РЯД: Согласия с документами -->
		<div class="flex flex-col gap-4 mt-2">
			<label class="flex items-center gap-3 cursor-pointer group">
				<div class="relative flex items-center justify-center w-6 h-6 shrink-0 rounded-md border-2 border-[#ff0080] group-hover:bg-pink-100 transition-colors bg-white/80">
					<input x-model="agreePrivacy" id="agree-privacy" type="checkbox" class="peer sr-only">
					<svg class="w-4 h-4 text-[#ff0080] opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
					</svg>
				</div>
				<span class="text-sm font-medium text-gray-700">Соглашаюсь с <a href="{{ route('privacyPolicy') }}" class="text-[#ff0080] underline hover:text-[#e60073] transition-colors">политикой конфиденциальности</a></span>
			</label>
			<label class="flex items-center gap-3 cursor-pointer group">
				<div class="relative flex items-center justify-center w-6 h-6 shrink-0 rounded-md border-2 border-[#ff0080] group-hover:bg-pink-100 transition-colors bg-white/80">
					<input x-model="agreeOffer" id="agree-offer" type="checkbox" class="peer sr-only">
					<svg class="w-4 h-4 text-[#ff0080] opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
					</svg>
				</div>
				<span class="text-sm font-medium text-gray-700">Соглашаюсь с <a href="{{ route('publicOffer') }}" class="text-[#ff0080] underline hover:text-[#e60073] transition-colors">публичной офертой</a></span>
			</label>
		</div>

		<!-- 7 РЯД: Кнопка отправки -->
		<button type="submit" :disabled="!(agreePrivacy && agreeOffer)" class="w-full mt-4 font-medium text-base py-3.5 rounded-full flex items-center justify-center gap-2 transition-colors duration-300"
			:class="agreePrivacy && agreeOffer ? 'bg-[#ff0080] hover:bg-[#e60073] text-white shadow-md shadow-[#ff0080]/20 cursor-pointer' : 'bg-gray-300 text-gray-400 cursor-not-allowed'">
			<svg class="w-5 h-5 transform -rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
			Отправить
		</button>
	</form>
</div>

@script
<script>
	const DRAFT_KEY = 'newOrderFormDraft';
	const TEXT_FIELDS = ['userName', 'phone', 'size', 'date', 'description'];
	const CHECK_FIELDS = ['isUrgently', 'agreePrivacy', 'agreeOffer'];

	const fieldEl = (key) => {
		if (key === 'agreePrivacy') return document.getElementById('agree-privacy');
		if (key === 'agreeOffer') return document.getElementById('agree-offer');

		return document.querySelector(`[wire\\:model="${key}"]`);
	};

	const saveDraft = () => {
		const data = {};

		TEXT_FIELDS.forEach((key) => {
			const el = fieldEl(key);
			if (el) data[key] = el.value;
		});

		CHECK_FIELDS.forEach((key) => {
			const el = fieldEl(key);
			if (el) data[key] = el.checked;
		});

		localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
	};

	try {
		const draft = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');

		TEXT_FIELDS.forEach((key) => {
			const el = fieldEl(key);
			if (el && draft[key] !== undefined && draft[key] !== null) {
				el.value = draft[key];
				el.dispatchEvent(new Event('input', { bubbles: true }));
				$wire.set(key, draft[key]);
			}
		});

		CHECK_FIELDS.forEach((key) => {
			const el = fieldEl(key);
			if (el && draft[key] !== undefined && draft[key] !== null) {
				el.checked = Boolean(draft[key]);
				el.dispatchEvent(new Event('change', { bubbles: true }));
				$wire.set(key, Boolean(draft[key]));
			}
		});
	} catch (error) {}

	$wire.on('order-created', () => {
		localStorage.removeItem(DRAFT_KEY);
	});

	const form = document.querySelector('form[wire\\:submit="saveOrder"]');

	if (form) {
		form.addEventListener('input', saveDraft);
		form.addEventListener('change', saveDraft);
	}
</script>
@endscript