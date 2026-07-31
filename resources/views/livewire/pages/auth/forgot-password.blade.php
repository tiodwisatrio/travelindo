<?php

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.auth-split')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $throttleKey = 'forgot-password|'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 6)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->addError('email', trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]));

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    <h1 class="text-3xl font-bold text-slate-900">Lupa Password</h1>
    <p class="text-sm text-slate-500 mt-1 mb-8">Masukkan email Anda, kami akan kirimkan link untuk reset password.</p>

    <x-auth-session-status class="mb-4 text-sm font-medium text-success-text" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="space-y-4">
        <div>
            <input wire:model="email" id="email" type="email" name="email" required autofocus
                   placeholder="Email"
                   class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#5D50C6] focus:border-[#5D50C6] transition-colors duration-150">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-danger" />
        </div>

        <button type="submit"
                class="w-full bg-[#5D50C6] hover:bg-[#4A40A0] text-white font-semibold text-sm rounded-xl px-4 py-3 transition-colors duration-150">
            Kirim Link Reset
        </button>
    </form>

    <a href="{{ route('login') }}" wire:navigate class="mt-6 flex items-center justify-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition-colors duration-150">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Kembali ke Login
    </a>
</div>
