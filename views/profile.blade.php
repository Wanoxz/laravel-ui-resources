<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight">Pengaturan Profil</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola informasi akun, alamat email, dan keamanan kata sandi Anda.</p>
        </div>

        <div class="space-y-8">
            <!-- Kartu Info Profil -->
            <div class="p-6 sm:p-8 bg-white dark:bg-slate-800 shadow-xl shadow-slate-200/40 dark:shadow-none border border-slate-100 dark:border-slate-700/60 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-indigo-50 dark:text-indigo-900/20 group-hover:scale-110 transition-transform duration-500 pointer-events-none">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <div class="max-w-xl relative z-10">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <!-- Kartu Update Sandi -->
            <div class="p-6 sm:p-8 bg-white dark:bg-slate-800 shadow-xl shadow-slate-200/40 dark:shadow-none border border-slate-100 dark:border-slate-700/60 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-sky-50 dark:text-sky-900/20 group-hover:scale-110 transition-transform duration-500 pointer-events-none">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                </div>
                <div class="max-w-xl relative z-10">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <!-- Kartu Hapus Akun -->
            <div class="p-6 sm:p-8 bg-white dark:bg-slate-800 shadow-xl shadow-slate-200/40 dark:shadow-none border border-slate-100 dark:border-slate-700/60 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-rose-50 dark:text-rose-900/10 group-hover:scale-110 transition-transform duration-500 pointer-events-none">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                </div>
                <div class="max-w-xl relative z-10">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>