<div class="max-w-7xl mx-auto py-4 sm:py-8 px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8 gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 dark:text-white tracking-tight">Akun Trading</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola portofolio akun trading Anda di satu tempat.</p>
        </div>
        <button wire:click="create" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 dark:shadow-none font-semibold hover:-translate-y-0.5 transition-all">
            + Tambah Akun
        </button>
    </div>

    @if (session()->has('message'))
        <div x-data x-init="Swal.fire({ title: 'Berhasil!', text: '{{ session('message') }}', icon: 'success', toast: true, position: 'top-end', timer: 3000, showConfirmButton: false, timerProgressBar: true, background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff', color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a' });"></div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($accounts as $account)
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 sm:p-6 border {{ $account->is_active ? 'border-slate-200/60 dark:border-slate-700/60 shadow-xl shadow-slate-200/40 dark:shadow-none' : 'border-dashed border-slate-300 dark:border-slate-700 opacity-70' }} relative overflow-hidden transition-all duration-300 group hover:-translate-y-1">
                
                <div class="absolute -right-6 -bottom-6 text-indigo-50 dark:text-slate-900/40 group-hover:scale-110 transition-transform duration-500 pointer-events-none">
                    <svg class="w-32 h-32 sm:w-36 sm:h-36" fill="currentColor" viewBox="0 0 24 24"><path d="M21 18v1a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1h-9a2 2 0 00-2 2v8a2 2 0 002 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
                </div>

                @if($account->is_active)
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                @endif

                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-5">
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest {{ $account->is_active ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400' }}">
                            {{ $account->is_active ? 'Active' : 'Archived' }}
                        </span>
                        
                        <div class="flex space-x-1.5 bg-slate-50 dark:bg-slate-900/50 p-1 rounded-lg border border-slate-100 dark:border-slate-700/60 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                            <button wire:click="edit({{ $account->id }})" title="Edit" class="p-1.5 text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            
                            <button wire:click="toggleArchive({{ $account->id }})" title="Archive" class="p-1.5 transition-colors rounded-md {{ $account->is_active ? 'text-slate-400 hover:text-amber-600 dark:hover:text-amber-400' : 'text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                                @if($account->is_active) 
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                @else 
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v4H9V9z"></path></svg> 
                                @endif
                            </button>

                            <button type="button" @click="Swal.fire({title: 'Hapus Akun Trading?', text: 'Tindakan ini akan menghapus permanen SEMUA jurnal dan data pada akun ini.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f43f5e', cancelButtonColor: '#64748b', confirmButtonText: 'Hapus Permanen', background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff', color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a'}).then((result) => { if (result.isConfirmed) { $wire.delete({{ $account->id }}); } })" class="p-1.5 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>

                    <h3 class="text-lg sm:text-xl font-bold text-slate-800 dark:text-white truncate">{{ $account->account_name }}</h3>
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wide">
                        {{ $account->broker_name }} <span class="mx-1">•</span> <span class="text-indigo-600 dark:text-indigo-400">{{ $account->currency }}</span>
                    </p>

                    <div class="mt-5 sm:mt-6 pt-4 sm:pt-5 border-t border-slate-100 dark:border-slate-700/60">
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 mb-1 uppercase tracking-widest font-bold">Current Equity</p>
                        <p class="text-2xl sm:text-3xl font-bold text-slate-800 dark:text-white truncate">
                            <span class="text-sm sm:text-base text-slate-400 dark:text-slate-500 mr-1 font-semibold">{{ $account->currency === 'IDR' ? 'Rp' : ($account->currency === 'USC' ? 'USC' : '$') }}</span>{{ number_format($account->current_equity, 2) }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full p-16 text-center bg-white dark:bg-slate-800 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 shadow-sm">
                <svg class="mx-auto h-12 w-12 text-slate-300 dark:text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <p class="text-base font-semibold text-slate-600 dark:text-slate-300">Belum ada akun trading.</p>
            </div>
        @endforelse
    </div>

    @if($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 transition-opacity">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[95vh] border border-slate-100 dark:border-slate-700">
                
                <div class="shrink-0 px-4 py-4 sm:px-6 sm:py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 flex justify-between items-center rounded-t-2xl">
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">{{ $accountId ? 'Edit Akun Trading' : 'Tambah Akun Baru' }}</h3>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-rose-500 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit.prevent="store" class="flex flex-col overflow-hidden">
                    <div class="overflow-y-auto p-4 sm:p-6 space-y-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Nama Akun</label>
                            <input type="text" wire:model="account_name" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 font-medium transition-colors" required>
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Nama Broker</label>
                            <input type="text" wire:model="broker_name" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 font-medium transition-colors" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Mata Uang</label>
                                <select wire:model="currency" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 transition-colors px-4 py-2.5 font-bold">
                                    <option value="USD">USD ($)</option>
                                    <option value="IDR">IDR (Rp)</option>
                                    <option value="USC">USC (US Cent)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Modal Awal</label>
                                <input type="number" step="0.01" wire:model="initial_balance" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 transition-colors px-4 py-2.5 font-black" {{ $accountId ? 'disabled' : 'required' }}>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 p-4 sm:p-6 border-t border-slate-100 dark:border-slate-700 flex justify-end space-x-3 bg-slate-50/50 dark:bg-slate-900/30 rounded-b-2xl">
                        <button type="button" wire:click="closeModal" class="px-5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 rounded-xl font-bold shadow-sm">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 dark:shadow-none">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>