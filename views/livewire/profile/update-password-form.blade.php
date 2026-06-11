<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-bold text-slate-800 dark:text-white">Perbarui Kata Sandi</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>
    </header>

    <form wire:submit="updatePassword" class="mt-6 space-y-5">
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Kata Sandi Saat Ini</label>
            <input wire:model="current_password" type="password" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 transition-colors" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2 text-rose-500 font-medium" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Kata Sandi Baru</label>
            <input wire:model="password" type="password" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 transition-colors" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500 font-medium" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Konfirmasi Kata Sandi Baru</label>
            <input wire:model="password_confirmation" type="password" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 transition-colors" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-500 font-medium" />
        </div>

        <div class="flex items-center gap-4 pt-3">
            <button type="submit" class="px-5 py-2 bg-slate-800 dark:bg-slate-100 text-white dark:text-slate-900 rounded-xl hover:bg-slate-900 dark:hover:bg-white transition-all font-semibold shadow-lg shadow-slate-200 dark:shadow-none hover:-translate-y-0.5">Ubah Sandi</button>
            <x-action-message class="me-3" on="password-updated">
                <span class="text-sm font-medium text-emerald-600 dark:text-emerald-400 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Tersimpan</span>
            </x-action-message>
        </div>
    </form>
</section>