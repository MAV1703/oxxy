<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Разлогиниваем любого авторизованного пользователя при открытии страницы входа.
     */
    public function mount(): void
    {
        if (auth()->check()) {
            auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('main', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
		<div class="flex gap-2 justify-center m-4">
			<img src="{{ asset('images/sprayleft.png') }}" class="w-10 transform -rotate-3"> 
			<h1 class="font-daysOne font-bold italic text-[#0f2a55] text-2xl transform -rotate-3">Добро пожаловать!</h1>
			<img src="{{ asset('images/sprayright.png') }}" class="w-10 transform -rotate-3">
		</div>
		<p class="font-daysOne text-sm text-[#0f2a55] text-center m-6">Войдите в аккаунт, чтобы управлять заказами и макетами</p>
		
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Пароль')" />

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between px-10 my-6">
			<label for="remember" class="inline-flex items-center">
				<input 
					wire:model="form.remember" 
					id="remember" 
					type="checkbox" 
					class="rounded border-gray-300 text-[#ff0080] shadow-sm focus:outline-none focus:ring-0 focus:ring-offset-0" 
					name="remember"
				>
				<span class="ms-2 text-sm text-gray-600">{{ __('Запомнить меня') }}</span>
			</label>
			 @if (Route::has('password.request'))
                <a class="underline decoration-dashed text-sm text-[#ff0080] transition-all duration-300 hover:drop-shadow-[0_0_8px_rgba(255,0,128,0.8)] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Забыли пароль?') }}
                </a>
            @endif
		</div>

        <div class="flex items-center justify-end mt-4">
           

            <x-primary-button class="ms-3">
                {{ __('Войти') }}
            </x-primary-button>
        </div>
    </form>
</div>
