<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 h-[14vh] sm:h-[18vh] lg:h-[20vh] px-4 sm:px-8 lg:px-32 mb-[-20px]">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full gap-2">
			<a wire:navigate href="{{ route('main') }}" wire:navigate class="flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="..." class="w-20 sm:w-28 lg:w-36 m-1 sm:m-2">
            </a>
			@auth
				@if(auth()->user()->status == 'admin')
				<div class="flex flex-wrap gap-2 sm:gap-8 items-center justify-end">
					<p class="text-[#ff0080] font-daysOne max-w-[80px] sm:max-w-none truncate text-xs sm:text-sm lg:text-base">{{auth()->user()->name}}</p>
					<a href="{{ route('orders') }}" class="text-[#0f2a55] font-daysOne underline transition-all duration-300 ease-out transform hover:scale-110 hover:drop-shadow-[0_0_10px_rgba(15,42,85,0.6)] text-xs sm:text-sm lg:text-base">Заказы</a>
					<button wire:click="logout" class="p-1.5 sm:p-2 text-xs sm:text-sm bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-3 sm:px-4 text-white font-semibold hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200 whitespace-nowrap">
						Выйти
					</button>
				</div>
				@else
					<a wire:navigate href="{{ route('newOrder') }}" class="bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-3 sm:px-4 text-white font-semibold text-sm sm:text-base lg:text-lg hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200 whitespace-nowrap">Заказать макет</a>
				@endif
			@endauth
			@guest
				<a wire:navigate href="{{ route('newOrder') }}" class="bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-3 sm:px-4 text-white font-semibold text-sm sm:text-base lg:text-lg hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200 whitespace-nowrap">Заказать макет</a>
			@endguest
		</div>
	</div>
</nav>
			

