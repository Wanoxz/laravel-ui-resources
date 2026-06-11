<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-rose-600 dark:text-rose-400">Zona Berbahaya: Hapus Akun</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Setelah akun Anda dihapus, semua data profil, akun trading, dan jurnal di dalamnya akan terhapus secara permanen.</p>
    </header>

    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="px-5 py-2 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition-all font-semibold shadow-lg shadow-rose-200 dark:shadow-none hover:-translate-y-0.5">
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-6 sm:p-8 bg-white dark:bg-slate-800 rounded-2xl relative overflow-hidden">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Apakah Anda yakin?</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Harap masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun Anda secara permanen. Tindakan ini tidak dapat dibatalkan.</p>

            <div class="mt-6">
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Kata Sandi Anda</label>
                <input wire:model="password" type="password" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-rose-500 focus:ring-rose-500 px-4 py-2.5 transition-colors" placeholder="Masukkan kata sandi..." />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500 font-medium" />
            </div>

            <div class="mt-8 flex justify-end gap-3 pt-5 border-t border-slate-100 dark:border-slate-700/60">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition font-semibold shadow-sm">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition font-semibold shadow-lg shadow-rose-200 dark:shadow-none">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
