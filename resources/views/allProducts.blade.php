<x-app-layout>
		<x-slot:title> {{ $title }} </x-slot>
		<section class="w-full h-[40vh] sm:h-[50vh] lg:h-[60vh] bg-[#fdeef1] bg-contain bg-center bg-no-repeat relative" style="background-image: url('{{ asset('images/hero.png') }}')">
		</section>
		<livewire:allProductsFilter />
</x-app-layout>