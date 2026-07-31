<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.auth-split')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <h1 class="text-3xl font-bold text-slate-900">Login</h1>
    <p class="text-sm text-slate-500 mt-1 mb-8">Masuk ke panel admin</p>

    <x-auth-session-status class="mb-4 text-sm font-medium text-success-text" :status="session('status')" />

    <form wire:submit="login" class="space-y-4">
        <div>
            <input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username"
                   placeholder="Email"
                   class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition-colors duration-150">
            <x-input-error :messages="$errors->get('form.email')" class="mt-1.5 text-xs text-danger" />
        </div>

        <div>
            <input wire:model="form.password" id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Password"
                   class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition-colors duration-150">
            <x-input-error :messages="$errors->get('form.password')" class="mt-1.5 text-xs text-danger" />
        </div>

        <div class="flex items-center justify-between text-sm pt-1 pb-4">
            <label for="remember" class="inline-flex items-center gap-2 text-slate-600">
                <input wire:model="form.remember" id="remember" type="checkbox" name="remember"
                       class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors duration-150">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full bg-[#5D50C6] hover:bg-[#4A40A0] text-white font-semibold text-sm rounded-xl px-4 py-3 transition-colors duration-150">
            Login
        </button>
    </form>

    <a href="/" wire:navigate class="mt-6 flex items-center justify-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition-colors duration-150">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
</div>
