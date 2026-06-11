<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8 text-center sm:text-left">
        <h2 class="text-3xl font-bold text-slate-800 dark:text-white tracking-tight">Kalkulator Risiko</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Hitung batasan Lot yang aman sebelum entry posisi untuk menjaga ketahanan dana.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-3xl shadow-xl shadow-slate-200/40 dark:shadow-none p-8 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden">
            
            <div class="flex items-center gap-3 mb-6 border-b border-slate-100 dark:border-slate-700/60 pb-4">
                <div class="p-2 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg text-indigo-600 dark:text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Parameter Trading</h3>
            </div>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Tarik Saldo dari Akun</label>
                    <div class="relative">
                        <select wire:model.live="selectedAccountId" class="appearance-none block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-colors px-4 py-3 font-semibold shadow-inner">
                            <option value="">-- Ketik Modal Manual --</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->account_name }} ({{ $account->currency }})</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 dark:text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Modal / Equity</label>
                        <input type="number" step="0.01" wire:model.live="equity" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors px-4 py-3 font-bold text-lg shadow-inner">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Mata Uang</label>
                        <select wire:model.live="currency" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-colors px-4 py-3 font-semibold shadow-inner">
                            <option value="USD">USD ($)</option>
                            <option value="IDR">IDR (Rp)</option>
                            <option value="USC">USC (US Cent)</option>
                        </select>
                    </div>
                    
                    <div>
                        @if($currency === 'IDR')
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Kurs USD</label>
                            <input type="number" wire:model.live="exchange_rate" placeholder="15000" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors px-4 py-3 font-semibold shadow-inner">
                        @else
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">&nbsp;</label>
                            <div class="text-sm font-medium text-slate-400 dark:text-slate-500 py-3 flex items-center justify-center bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">Tidak perlu kurs</div>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-5 pt-6 border-t border-slate-100 dark:border-slate-700/60 mt-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Risiko Maksimal (%)</label>
                        <div class="relative">
                            <input type="number" step="0.1" wire:model.live="risk_percentage" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-rose-50/50 dark:bg-rose-950/10 text-rose-600 dark:text-rose-400 focus:border-rose-500 focus:ring-rose-500 transition-colors pl-4 pr-10 py-3 font-bold text-lg shadow-inner">
                            <span class="absolute right-4 top-3.5 text-rose-400 font-bold">%</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">Jarak Stop Loss</label>
                        <div class="relative">
                            <input type="number" step="0.1" wire:model.live="stop_loss_pips" placeholder="30" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors pl-4 pr-12 py-3 font-bold text-lg shadow-inner">
                            <span class="absolute right-4 top-3.5 text-slate-400 dark:text-slate-500 font-semibold text-sm">Pips</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 bg-indigo-50 dark:bg-indigo-500/10 rounded-xl p-4 flex gap-3 border border-indigo-100 dark:border-indigo-500/20">
                <svg class="w-5 h-5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-[11px] text-indigo-700 dark:text-indigo-300 font-medium leading-relaxed">
                    Perhitungan Lot ini menggunakan standar akun reguler (1 Pip = $10 USD per 1 Lot). Pastikan disesuaikan jika menggunakan spesifikasi contract size khusus.
                </p>
            </div>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-6">
            
            <div class="flex-1 bg-gradient-to-br from-white to-rose-50/50 dark:from-slate-800 dark:to-rose-950/20 rounded-3xl shadow-xl shadow-rose-100/30 dark:shadow-none p-8 border border-rose-100 dark:border-rose-900/30 flex flex-col justify-center items-center text-center relative overflow-hidden transition-transform duration-300 hover:scale-[1.02] group">
                <div class="absolute -top-6 -right-6 text-rose-100 dark:text-rose-900/10 pointer-events-none transition-transform group-hover:scale-110 duration-500">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="relative z-10 w-full">
                    <div class="mx-auto w-12 h-12 bg-rose-100 dark:bg-rose-500/20 rounded-full flex items-center justify-center mb-4 text-rose-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-xs text-rose-600/70 dark:text-rose-400 font-semibold uppercase tracking-widest mb-2">Potensi Kerugian</p>
                    <h3 class="text-4xl sm:text-5xl font-bold text-rose-600 dark:text-rose-400 tracking-tight">
                        <span class="text-2xl font-bold align-top mr-0.5">{{ $currency === 'IDR' ? 'Rp' : ($currency === 'USC' ? 'USC' : '$') }}</span>{{ number_format($risk_amount, $currency === 'IDR' ? 0 : 2) }}
                    </h3>
                    <p class="text-xs font-medium text-rose-500 dark:text-rose-400/80 mt-4 px-4">
                        Uang ini akan hilang dari saldo Anda jika terkena Stop Loss.
                    </p>
                </div>
            </div>

            <div class="flex-1 bg-gradient-to-br from-white to-indigo-50/50 dark:from-slate-800 dark:to-indigo-950/20 rounded-3xl shadow-xl shadow-indigo-100/30 dark:shadow-none p-8 border border-indigo-100 dark:border-indigo-900/30 flex flex-col justify-center items-center text-center relative overflow-hidden transition-transform duration-300 hover:scale-[1.02] group">
                <div class="absolute -bottom-6 -left-6 text-indigo-100 dark:text-indigo-900/10 pointer-events-none transition-transform group-hover:scale-110 duration-500">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="relative z-10 w-full">
                    <div class="mx-auto w-12 h-12 bg-indigo-100 dark:bg-indigo-500/20 rounded-full flex items-center justify-center mb-4 text-indigo-600 dark:text-indigo-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <p class="text-xs text-indigo-600/70 dark:text-indigo-400 font-semibold uppercase tracking-widest mb-2">Lot Maksimal</p>
                    <h3 class="text-5xl sm:text-6xl font-bold text-indigo-600 dark:text-indigo-400 tracking-tight">
                        {{ number_format($recommended_lot, 2) }} 
                    </h3>
                    <p class="text-xs font-medium text-indigo-500 dark:text-indigo-400/80 mt-4 px-4">
                        Gunakan ukuran lot ini untuk menjaga batas kerugian di <span class="font-bold">{{ $risk_percentage }}%</span>.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>