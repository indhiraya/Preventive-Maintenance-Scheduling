<x-app-layout>
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    <div class="h-full flex flex-col overflow-hidden p-8 pt-4 bg-gray-50/50">
        
        <div class="flex-none">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm flex justify-between items-center rounded-r-lg">
                    <div>
                        <p class="font-bold">Berhasil!</p>
                        <p class="text-sm">{!! session('success') !!}</p>
                    </div>
                    <button @click="show = false" class="text-green-700 font-bold">&times;</button>
                </div>
            @endif
        </div>

        <div class="flex flex-row gap-6 mb-8">
            
            <div class="flex-1 bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center min-w-0">
                <div class="flex-shrink-0 p-4 bg-blue-100 rounded-lg mr-5 text-blue-600">
                    <svg class="w-8 h-8 md:w-9 md:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div class="truncate">
                    <p class="text-[10px] md:text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1 truncate">
                        Total Alat Terdaftar
                    </p>
                    <h3 class="text-xl md:text-3xl font-extrabold text-gray-800">
                        {{ number_format($totalAlat) }}
                    </h3>
                </div>
            </div>

            <div class="flex-1 bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center min-w-0">
                <div class="flex-shrink-0 p-4 bg-indigo-100 rounded-lg mr-5 text-indigo-600">
                    <svg class="w-8 h-8 md:w-9 md:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="truncate">
                    <p class="text-[10px] md:text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1 truncate">
                        Jadwal Bulan Ini
                    </p>
                    <h3 class="text-xl md:text-3xl font-extrabold text-indigo-600">
                        {{ number_format($jadwalMingguIni) }}
                    </h3>
                </div>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8 flex-1 flex flex-col">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50 font-bold text-gray-800 flex-none">
                Jadwal Maintenance Bulan Ini ({{ now()->format('F Y') }})
            </div>
            
            <div class="flex-1 overflow-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold border-b text-center">EQUIP_NO</th>
                            <th class="px-6 py-4 font-semibold border-b text-center">Rencana Tanggal PM</th>
                            <th class="px-6 py-4 font-semibold border-b text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-center">
                        @forelse($monthlySchedules as $schedule)
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-medium text-gray-700">{{ $schedule->EQUIP_NO }}</td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ \Carbon\Carbon::parse($schedule->NEXT_PM_DATE)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if(\Carbon\Carbon::parse($schedule->NEXT_PM_DATE)->isPast())
                                        <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-[10px] font-bold uppercase">Terlewati</span>
                                    @else
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-[10px] font-bold uppercase">Mendatang</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-400 italic">
                                    Tidak ada jadwal maintenance untuk bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function handleCalculation(e) {
            if(!confirm('Proses analisis Weibull mungkin memakan waktu. Lanjutkan?')) return false;
            const btn = document.getElementById('btnCalculate');
            const icon = document.getElementById('iconSpin');
            const text = document.getElementById('btnText');
            btn.disabled = true;
            icon.classList.remove('hidden');
            text.innerText = 'Menganalisis Data...';
            return true;
        }
    </script>
</x-app-layout>