<x-app-layout>
		<x-slot:title> {{ $title }} </x-slot>
		<section class="w-full h-[60vh] bg-cover bg-center relative" style="background-image: url('{{ asset('images/hero.png') }}')">
		</section>
		<livewire:allProductsFilter />
</x-app-layout>