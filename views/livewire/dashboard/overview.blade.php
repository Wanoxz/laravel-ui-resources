<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <style>.hide-scrollbar::-webkit-scrollbar { display: none; } .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }</style>

    <div class="mb-8 flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-slate-800 dark:text-white tracking-tight">Dashboard Trading</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Pilih kartu akun di bawah ini untuk melihat detail statistiknya.</p>
        </div>
    </div>

    @if($accounts->isNotEmpty())
        <div class="flex space-x-5 overflow-x-auto pb-6 mb-4 snap-x hide-scrollbar">
            @foreach($accounts as $account)
                <div wire:click="selectAccount({{ $account->id }})" class="snap-start shrink-0 cursor-pointer w-64 p-5 rounded-2xl border transition-all duration-300 relative overflow-hidden group {{ $selectedAccountId === $account->id ? 'border-indigo-500 bg-white dark:bg-slate-800 shadow-lg ring-4 ring-indigo-50 dark:ring-indigo-900/20 transform scale-100' : 'border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 hover:bg-white dark:hover:bg-slate-800 hover:shadow-md scale-95 opacity-80 hover:opacity-100' }}">
                    @if($selectedAccountId === $account->id) <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div> @endif
                    <div class="flex justify-between items-center mb-3">
                        <span class="px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider rounded-md {{ $account->currency === 'IDR' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10' : 'bg-amber-50 text-amber-600 dark:bg-amber-500/10' }}">{{ $account->currency }}</span>
                        @if($selectedAccountId === $account->id) <div class="flex h-3 w-3 relative"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span></div> @endif
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white truncate text-xl">{{ $account->account_name }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $account->broker_name }}</p>
                </div>
            @endforeach
        </div>

        @php $simbol = $accountCurrency === 'IDR' ? 'Rp' : ($accountCurrency === 'USC' ? 'USC' : '$'); @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/30 dark:shadow-none p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group hover:-translate-y-1 transition-transform">
                <div class="absolute -right-6 -bottom-6 text-indigo-50 dark:text-indigo-900/20 group-hover:scale-110 transition-transform"><svg class="w-36 h-36" fill="currentColor" viewBox="0 0 24 24"><path d="M21 18v1a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v1h-9a2 2 0 00-2 2v8a2 2 0 002 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-2"><div class="p-2 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg></div><p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Equity</p></div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-4"><span class="text-lg font-medium text-slate-400 mr-1">{{ $simbol }}</span>{{ number_format($totalEquity, 2) }}</h3>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/30 dark:shadow-none p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group hover:-translate-y-1 transition-transform">
                <div class="absolute -right-4 -bottom-4 {{ $totalNetProfit >= 0 ? 'text-emerald-50 dark:text-emerald-900/20' : 'text-rose-50 dark:text-rose-900/20' }} group-hover:scale-110 transition-transform"><svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">@if($totalNetProfit >= 0) <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/> @else <path d="M16 18l2.29-2.29-4.88-4.88-4 4L2 7.41 3.41 6l6 6 4-4 6.3 6.29L22 12v6z"/> @endif</svg></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-2"><div class="p-2 {{ $totalNetProfit >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} dark:bg-opacity-10 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg></div><p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Net PnL</p></div>
                    <h3 class="text-3xl font-bold mt-4 {{ $totalNetProfit >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $totalNetProfit >= 0 ? '+' : '' }}{{ number_format($totalNetProfit, 2) }} <span class="text-sm font-medium text-slate-400">{{ $accountCurrency }}</span></h3>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/30 dark:shadow-none p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group hover:-translate-y-1 transition-transform">
                <div class="absolute -right-6 -bottom-6 text-sky-50 dark:text-sky-900/20 group-hover:scale-110 transition-transform"><svg class="w-36 h-36" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/></svg></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-2"><div class="p-2 bg-sky-50 dark:bg-sky-500/10 rounded-lg text-sky-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg></div><p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Win Rate</p></div>
                    <h3 class="text-3xl font-bold text-sky-600 dark:text-sky-400 mt-4">{{ number_format($winRate, 1) }}%</h3>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg shadow-slate-200/30 dark:shadow-none p-6 border border-slate-100 dark:border-slate-700/60 relative overflow-hidden group hover:-translate-y-1 transition-transform">
                <div class="absolute -right-4 -bottom-4 text-purple-50 dark:text-purple-900/20 group-hover:scale-110 transition-transform"><svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M11.99 18.54l-7.37-5.73L3 14.07l9 7 9-7-1.63-1.27-7.38 5.74zM12 16l7.36-5.73L21 9l-9-7-9 7 1.63 1.27L12 16z"/></svg></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-2"><div class="p-2 bg-purple-50 dark:bg-purple-500/10 rounded-lg text-purple-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></div><p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Trades</p></div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-4">{{ $totalTrades }} <span class="text-sm font-normal text-slate-400">Posisi</span></h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-100 dark:border-slate-700/60 p-6 relative">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-6">Frekuensi Win & Loss (7 Hari Terakhir)</h3>
                <div id="performanceChart" wire:ignore class="w-full h-80"></div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-100 dark:border-slate-700/60 flex flex-col overflow-hidden">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Aktivitas Terakhir</h3>
                </div>
                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    @forelse($recentJournals as $journal)
                        <div class="flex items-center justify-between p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700/60 shadow-sm hover:shadow transition">
                            <div>
                                <p class="font-semibold text-slate-800 dark:text-white text-sm">{{ $journal->pair }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">{{ $journal->entry_date->format('d M, H:i') }} • <span class="{{ $journal->position_type === 'BUY' ? 'text-indigo-500' : 'text-rose-500' }} font-semibold">{{ $journal->position_type }}</span></p>
                            </div>
                            <div class="text-right">
                                @if($journal->outcome_status === 'profit') <span class="text-sm font-bold text-emerald-600">+{{ $journal->outcome_amount }}</span>
                                @elseif($journal->outcome_status === 'loss') <span class="text-sm font-bold text-rose-600">-{{ $journal->outcome_amount }}</span>
                                @else <span class="text-[10px] uppercase tracking-wider font-semibold px-2 py-1 bg-slate-100 dark:bg-slate-700 text-slate-500 rounded-md">Running</span> @endif
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center py-8"><p class="text-sm text-slate-500">Belum ada riwayat jurnal.</p></div>
                    @endforelse
                </div>
                <div class="p-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50"><a href="{{ route('journals.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold block text-center w-full">Lihat Seluruh Jurnal &rarr;</a></div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener('livewire:initialized', () => {
                var options = {
                    series: [{ name: 'Profit (Win)', data: @json($chartData['profit']) }, { name: 'Loss', data: @json($chartData['loss']) }],
                    chart: { type: 'bar', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
                    colors: ['#10B981', '#F43F5E'],
                    plotOptions: { bar: { horizontal: false, columnWidth: '40%', borderRadius: 6 } },
                    dataLabels: { enabled: false },
                    stroke: { show: true, width: 3, colors: ['transparent'] },
                    xaxis: { categories: @json($chartLabels), axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: '#64748b' } } },
                    yaxis: { labels: { formatter: function (val) { return Math.floor(val); }, style: { colors: '#64748b' } }, tickAmount: 4 },
                    fill: { opacity: 1 },
                    tooltip: { theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light' },
                    grid: { borderColor: document.documentElement.classList.contains('dark') ? '#334155' : '#f1f5f9', strokeDashArray: 4 }
                };
                var chart = new ApexCharts(document.querySelector("#performanceChart"), options); chart.render();
                window.addEventListener('update-chart', (event) => { chart.updateSeries([{ name: 'Profit (Win)', data: event.detail.profit }, { name: 'Loss', data: event.detail.loss }]); });
            });
        </script>
    @else
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg p-16 text-center"><h3 class="text-xl font-bold text-slate-900 dark:text-white">Belum ada Akun Trading</h3><a href="{{ route('trading-accounts.index') }}" class="mt-4 inline-flex items-center px-6 py-3 bg-indigo-600 rounded-xl font-semibold text-white shadow-lg hover:bg-indigo-700">Buat Akun Trading</a></div>
    @endif
</div>