<x-app-layout>
		<x-slot:title> {{ $title }} </x-slot>
		<section class="w-full h-[30vh] sm:h-[50vh] lg:h-[60vh] bg-[#fdeef1] bg-cover bg-center bg-no-repeat relative" style="background-image: url('{{ asset('images/hero.png') }}')">
		</section>
		<livewire:allProductsFilter />
</x-app-layout>