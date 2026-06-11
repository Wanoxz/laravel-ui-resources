<div class="max-w-7xl mx-auto py-4 sm:py-8 px-4 sm:px-6 lg:px-8">
    
    <!-- Header & Filter Premium -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 sm:mb-8 gap-4 sm:gap-5">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 dark:text-white tracking-tight">Jurnal Trading</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Rekam dan evaluasi setiap keputusan trading Anda.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-3 w-full md:w-auto">
            <select wire:model.live="selectedAccountId" class="w-full sm:w-auto rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-semibold py-2 sm:py-2.5">
                <option value="">-- Semua Akun --</option>
                @foreach($accounts as $account) 
                    <option value="{{ $account->id }}">{{ $account->account_name }}</option> 
                @endforeach
            </select>

            <select wire:model.live="timeFilter" class="w-full sm:w-auto rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-semibold py-2 sm:py-2.5">
                <option value="all">Semua Waktu</option> 
                <option value="today">Hari Ini</option> 
                <option value="this_month">Bulan Ini</option> 
                <option value="this_year">Tahun Ini</option>
            </select>

            <button wire:click="create" class="w-full sm:w-auto px-5 py-2 sm:py-2.5 bg-indigo-600 text-white rounded-xl shadow-lg shadow-indigo-200 dark:shadow-none font-semibold hover:bg-indigo-700 transition">
                + Tambah Jurnal
            </button>
        </div>
    </div>

    @if (session()->has('message')) 
        <div x-data x-init="Swal.fire({ title: 'Berhasil!', text: '{{ session('message') }}', icon: 'success', toast: true, position: 'top-end', timer: 3000, showConfirmButton: false, timerProgressBar: true, background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff', color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a' });"></div> 
    @endif

    <!-- Mini Dashboard -->
    @if($selectedAccountData)
        @php 
            $waktuLabel = ['all'=>'Semua Waktu', 'today'=>'Hari Ini', 'this_month'=>'Bulan Ini', 'this_year'=>'Tahun Ini'][$timeFilter]; 
            $mataUangSymbol = $selectedAccountData->currency === 'IDR' ? 'Rp' : ($selectedAccountData->currency === 'USC' ? 'USC' : '$'); 
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mb-6 sm:mb-8">
            
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/40 dark:shadow-none p-5 sm:p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-indigo-50 dark:text-slate-700/30 pointer-events-none transition-transform group-hover:scale-110 duration-500"><svg class="w-32 h-32 sm:w-36 sm:h-36" fill="currentColor" viewBox="0 0 24 24"><path d="M21 18v1a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1h-9a2 2 0 00-2 2v8a2 2 0 002 2h9zm-9-2h10V8H12v8z"/></svg></div>
                <div class="relative z-10">
                    <p class="text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-widest mb-1">Akun Aktif</p>
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white truncate">{{ $selectedAccountData->account_name }}</h3>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-2 uppercase">Current Equity</p>
                    <p class="text-xl font-bold text-slate-800 dark:text-white mt-1"><span class="text-xs mr-1 text-slate-400 font-medium">{{ $mataUangSymbol }}</span>{{ number_format($selectedAccountData->current_equity, 2) }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/40 dark:shadow-none p-5 sm:p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group">
                <div class="absolute -right-4 -bottom-4 {{ $netProfit >= 0 ? 'text-emerald-50 dark:text-emerald-950/20' : 'text-rose-50 dark:text-rose-950/20' }} pointer-events-none transition-transform group-hover:scale-110 duration-500"><svg class="w-28 h-28 sm:w-32 sm:h-32" fill="currentColor" viewBox="0 0 24 24">@if($netProfit >= 0) <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/> @else <path d="M16 18l2.29-2.29-4.88-4.88-4 4L2 7.41 3.41 6l6 6 4-4 6.3 6.29L22 12v6z"/> @endif</svg></div>
                <div class="relative z-10">
                    <p class="text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-widest mb-1">Net PnL ({{ $waktuLabel }})</p>
                    <h3 class="text-2xl font-bold mt-1 {{ $netProfit >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $netProfit >= 0 ? '+' : '' }}{{ number_format($netProfit, 2) }} <span class="text-xs font-normal text-slate-400 dark:text-slate-500">{{ $selectedAccountData->currency }}</span></h3>
                    <div class="mt-2 text-[10px] flex gap-2 font-semibold uppercase">
                        <span class="text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-1 rounded-md">Profit: +{{ number_format($totalProfit, 2) }}</span>
                        <span class="text-rose-600 bg-rose-50 dark:bg-rose-500/10 px-2 py-1 rounded-md">Loss: -{{ number_format($totalLoss, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/40 dark:shadow-none p-5 sm:p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-sky-50 dark:text-slate-700/30 pointer-events-none transition-transform group-hover:scale-110 duration-500"><svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg></div>
                <div class="relative z-10">
                    <p class="text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-widest mb-1">Win Rate</p>
                    <h3 class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">{{ number_format($winRate, 1) }}%</h3>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 font-medium">Dari <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $totalTrades }}</span> posisi.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Tabel Data Jurnal Premium -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/40 dark:shadow-none border border-slate-100 dark:border-slate-700/60 overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/60 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider hidden sm:inline">Tampilkan</span>
                <select wire:model.live="perPage" class="rounded-lg border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-xs sm:text-sm py-1.5 pl-2 sm:pl-3 pr-6 sm:pr-8 font-medium">
                    <option value="10">10</option> 
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider">Total: <span class="font-bold text-slate-800 dark:text-white text-xs sm:text-sm">{{ $journals->total() }}</span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 text-[10px] sm:text-[11px] uppercase tracking-widest font-semibold">
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60 whitespace-nowrap">Waktu</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60">Akun</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60">Pair</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60">Posisi & Lot</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60">Hasil</th>
                        <!-- Kolom Analisa Dikembalikan -->
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60 text-center">Analisa</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-100 dark:border-slate-700/60 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    @forelse($journals as $journal)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/40 transition">
                            <!-- Format Waktu Dikembalikan -->
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-slate-800 dark:text-slate-200 whitespace-nowrap font-medium">
                                {{ $journal->entry_date->format('d M Y, H:i') }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                @php $acc = collect($accounts)->firstWhere('id', $journal->trading_account_id); @endphp
                                <span class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-2.5 py-1 rounded-md text-xs font-semibold whitespace-nowrap">{{ $acc ? $acc->account_name : 'Dihapus' }}</span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <p class="font-bold text-slate-800 dark:text-white text-xs sm:text-sm tracking-wide">{{ $journal->pair }}</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 capitalize mt-0.5 font-medium">{{ $journal->trading_label }}</p>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm whitespace-nowrap">
                                <!-- Perubahan Warna Badge BUY (Emerald/Hijau) & SELL (Rose/Merah) -->
                                <span class="px-2 py-1 rounded-md text-[10px] font-semibold uppercase {{ $journal->position_type === 'BUY' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400' }}">{{ $journal->position_type }}</span>
                                <span class="ml-1 sm:ml-2 font-semibold text-slate-600 dark:text-slate-300">{{ $journal->lot_size }}</span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-bold whitespace-nowrap">
                                @if($journal->outcome_status === 'profit') <span class="text-emerald-600 dark:text-emerald-400">+{{ number_format($journal->outcome_amount, 2) }}</span> 
                                @elseif($journal->outcome_status === 'loss') <span class="text-rose-600 dark:text-rose-400">-{{ number_format($journal->outcome_amount, 2) }}</span> 
                                @else <span class="text-[9px] sm:text-[10px] uppercase font-semibold tracking-wider bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 px-2 py-1 rounded-md">Running</span> @endif
                            </td>
                            
                            <!-- Isi Kolom Analisa Dikembalikan -->
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-center">
                                @if($journal->images->isNotEmpty())
                                    <a href="{{ Storage::url($journal->images->first()->file_path) }}" target="_blank" class="inline-block" title="Lihat Analisa">
                                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg overflow-hidden border-2 border-slate-200 dark:border-slate-600 hover:border-indigo-500 dark:hover:border-indigo-400 transition-colors shadow-sm mx-auto">
                                            <img src="{{ Storage::url($journal->images->first()->file_path) }}" class="w-full h-full object-cover">
                                        </div>
                                    </a>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600 text-xl block leading-none">-</span>
                                @endif
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-right">
                                <div class="flex justify-end space-x-1 sm:space-x-2">
                                    <button wire:click="view({{ $journal->id }})" class="p-1 sm:p-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 shadow-sm" title="View"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></button>
                                    <button wire:click="edit({{ $journal->id }})" class="p-1 sm:p-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 shadow-sm" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></button>
                                    <button type="button" @click="Swal.fire({title: 'Hapus Jurnal?', text: 'Tindakan ini tidak dapat dibatalkan!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f43f5e', cancelButtonColor: '#64748b', confirmButtonText: 'Hapus', cancelButtonText: 'Batal', background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff', color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a'}).then((result) => { if (result.isConfirmed) { $wire.delete({{ $journal->id }}); } })" class="p-1 sm:p-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-500 dark:text-rose-400 hover:text-rose-600 shadow-sm" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-12 text-center"><div class="flex flex-col items-center justify-center"><svg class="w-12 h-12 text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg><p class="text-sm font-medium text-slate-500 dark:text-slate-400">Belum ada riwayat jurnal yang ditemukan.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($journals->hasPages()) <div class="px-4 sm:px-6 py-3 sm:py-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50">{{ $journals->links() }}</div> @endif
    </div>

    <!-- MODAL FORM TAMBAH/EDIT JURNAL -->
    @if($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 sm:p-6 transition-opacity">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-3xl flex flex-col max-h-[95vh] border border-slate-100 dark:border-slate-700">
                
                <div class="shrink-0 px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50 flex justify-between items-center rounded-t-2xl">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-white">{{ $journalId ? 'Edit Jurnal' : 'Tambah Jurnal Baru' }}</h3>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-rose-500 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>

                <form wire:submit.prevent="store" class="flex flex-col overflow-hidden">
                    <div class="overflow-y-auto p-4 sm:p-6 space-y-4 sm:space-y-5">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Akun Trading</label>
                                <select wire:model="trading_account_id" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium">
                                    @foreach($accounts as $account) <option value="{{ $account->id }}">{{ $account->account_name }}</option> @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Waktu Entry</label>
                                <input type="datetime-local" wire:model="entry_date" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Pair</label>
                                <input type="text" wire:model="pair" placeholder="XAUUSD" class="block w-full uppercase rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-bold" required>
                            </div>
                            <div class="grid grid-cols-2 sm:col-span-2 gap-4 sm:gap-5">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Posisi</label>
                                    <select wire:model="position_type" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-bold">
                                        <option value="BUY">BUY</option> <option value="SELL">SELL</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Lot Size</label>
                                    <input type="number" step="0.01" wire:model="lot_size" placeholder="0.10" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-bold" required>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Entry Price</label>
                                <input type="number" step="0.00000001" wire:model="entry_price" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium" required>
                            </div>
                            <div class="grid grid-cols-2 sm:col-span-2 gap-4 sm:gap-5">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Stop Loss</label>
                                    <input type="number" step="0.00000001" wire:model="stop_loss" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-rose-50/50 dark:bg-rose-900/10 text-rose-600 dark:text-rose-400 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Take Profit</label>
                                    <input type="number" step="0.00000001" wire:model="take_profit" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-emerald-50/50 dark:bg-emerald-900/10 text-emerald-600 dark:text-emerald-400 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Label Trading</label>
                                <select wire:model="trading_label" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium">
                                    <option value="scalping">Scalping</option> <option value="intraday">Intraday</option> <option value="swing">Swing</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Catatan & Upload</label>
                                <textarea wire:model="notes" rows="2" placeholder="Catatan analisa..." class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-medium mb-3"></textarea>
                                <input type="file" wire:model="image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:uppercase file:bg-indigo-50 dark:file:bg-slate-700 text-indigo-600 dark:file:text-slate-300">
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-slate-900/60 p-4 sm:p-5 rounded-2xl border border-slate-100 dark:border-slate-700/60 mt-4">
                            <h4 class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-white mb-3">Hasil Trading (Jika Ditutup)</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                <select wire:model="outcome_status" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-bold">
                                    <option value="">-- Masih Terbuka --</option> <option value="profit">PROFIT</option> <option value="loss">LOSS</option>
                                </select>
                                <input type="number" step="0.01" wire:model="outcome_amount" placeholder="Nominal PnL" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-3 py-2 sm:px-4 sm:py-2.5 text-sm font-bold">
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 p-4 sm:p-6 border-t border-slate-100 dark:border-slate-700/60 flex justify-end space-x-3 bg-slate-50/30 dark:bg-slate-800/30 rounded-b-2xl">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 rounded-xl font-semibold text-sm transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-semibold shadow-lg shadow-indigo-200 dark:shadow-none text-sm transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL VIEW DETAIL JURNAL -->
    @if($isViewOpen && $viewingJournal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 sm:p-6 transition-opacity">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col max-h-[95vh] border border-slate-100 dark:border-slate-700">
                <div class="shrink-0 flex justify-between items-center px-4 py-4 sm:px-6 sm:py-5 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50 rounded-t-2xl">
                    <h3 class="text-base font-bold text-slate-800 dark:text-white flex items-center gap-2">Detail: <span class="text-indigo-600 dark:text-indigo-400">{{ $viewingJournal->pair }}</span></h3>
                    <button wire:click="closeViewModal" class="text-slate-400 hover:text-rose-500 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <div class="overflow-y-auto p-4 sm:p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5 mb-6 sm:mb-8">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status</p>
                            @if($viewingJournal->outcome_status === 'profit') <p class="font-bold text-emerald-600 dark:text-emerald-400 text-sm sm:text-base">PROFIT</p>
                            @elseif($viewingJournal->outcome_status === 'loss') <p class="font-bold text-rose-600 dark:text-rose-400 text-sm sm:text-base">LOSS</p>
                            @else <p class="font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700 px-2 py-0.5 rounded text-[9px] uppercase tracking-wider">RUNNING</p> @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Posisi</p>
                            <p class="font-bold text-sm sm:text-base {{ $viewingJournal->position_type === 'BUY' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $viewingJournal->position_type }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Lot</p>
                            <p class="font-bold text-slate-800 dark:text-white text-sm sm:text-base">{{ $viewingJournal->lot_size }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Waktu</p>
                            <p class="font-bold text-slate-800 dark:text-white text-xs sm:text-sm">{{ $viewingJournal->entry_date->format('d M y, H:i') }}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 p-4 sm:p-5 bg-slate-50 dark:bg-slate-900 rounded-2xl mb-6 border border-slate-100 dark:border-slate-700/60">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Entry Price</p>
                            <p class="font-mono text-sm sm:text-base font-bold text-slate-800 dark:text-white">{{ rtrim(rtrim(number_format($viewingJournal->entry_price, 8), '0'), '.') }}</p>
                        </div>
                        <div class="grid grid-cols-2 sm:col-span-2 gap-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Stop Loss</p>
                                <p class="font-mono text-sm sm:text-base font-bold text-rose-600 dark:text-rose-400">{{ $viewingJournal->stop_loss ? rtrim(rtrim(number_format($viewingJournal->stop_loss, 8), '0'), '.') : '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Take Profit</p>
                                <p class="font-mono text-sm sm:text-base font-bold text-emerald-600 dark:text-emerald-400">{{ $viewingJournal->take_profit ? rtrim(rtrim(number_format($viewingJournal->take_profit, 8), '0'), '.') : '-' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Catatan Trading</p>
                        <div class="p-4 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 min-h-[60px] leading-relaxed">
                            {{ $viewingJournal->notes ?: 'Tidak ada catatan.' }}
                        </div>
                    </div>
                    
                    @if($viewingJournal->images->isNotEmpty())
                        <div class="mt-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Gambar Analisa</p>
                            <img src="{{ Storage::url($viewingJournal->images->first()->file_path) }}" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>