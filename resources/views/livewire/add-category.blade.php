<div class="px-0 sm:px-6 lg:px-20">
	<div class="flex flex-wrap gap-2 justify-end mt-4 items-center">
		<img src="{{ asset('images/sprayleft.png') }}" class="w-6 sm:w-8 lg:w-10 transform -rotate-3" loading="lazy">
		<h2 class="transform -rotate-3 text-white bg-[#ff0080]/50 py-1.5 sm:py-2 px-3 sm:px-4 text-lg sm:text-2xl lg:text-3xl font-daysOne font-bold italic text-shadow-lg">Добавить категорию</h2>
		<img src="{{ asset('images/sprayright.png') }}" class="w-6 sm:w-8 lg:w-10 transform -rotate-3" loading="lazy">
	</div>
    <form wire:submit="addCategory" class="mt-4 flex flex-col sm:flex-row gap-4 items-stretch sm:items-center justify-end">
		<input wire:model="category_name" placeholder="Название категории" class="mt-2 rounded-lg border-[gray]/40 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 w-full sm:w-auto">
		<button type="submit" class="flex items-center gap-2 text-white bg-[#ff0080] rounded-full py-2 px-4 font-semibold justify-center hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">Добавить</button>
	</form>
</div>
