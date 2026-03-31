<x-app-layout>
    <x-slot name="header">
        All Jadwal Maintenance
    </x-slot>

    @php
$fieldNames = [
    'DSTRCT_CODE',
    'WORK_ORDER',
    'WO_DESC',
    'STD_JOB_NO',
    'SJ_DSTRCT_CODE',
    'WO_TYPE',
    'MAINT_TYPE',
    'ORIG_PRIORITY',
    'ORIGINATOR_ID',
    'WO_STATUS_M',
    'WO_STATUS_U',
    'RAISED_DATE',
    'BULAN',
    'BULAN_TEXT',
    'REQ_BY_DATE',
    'PLAN_FIN_DATE',
    'COMPLETED_BY',
    'CLOSED_DT',
    'PARENT_WO',
    'WORK_GROUP',
    'ASSIGN_PERSON',
    'PLAN_PRIORITY',
    'EQUIP_NO',
    'TAHUN',
    'BULAN2',
    'ACCOUNT_CODE',
    'FUNGSI'
];
    @endphp

    <div class="p-6 border-b bg-gray-50">
        <form method="GET" action="{{ route('next_pm.index') }}" class="flex gap-3 items-center">
    
            <input type="text" name="equip_no" value="{{ request('equip_no') }}" placeholder="Cari EQUIP NO..."
                class="border rounded-lg px-4 py-2 text-sm w-64 focus:ring focus:ring-blue-200 text-black">
    
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold 
                       hover:bg-white hover:text-blue-600 border border-blue-600 transition">
                Search
            </button>
    
            <a href="{{ route('next_pm.index') }}"
                class="px-4 py-2 rounded-lg border border-gray-400 text-gray-600 hover:bg-gray-100 transition">
                Reset
            </a>
    
        </form>
    </div>

    <div class="h-screen flex flex-col overflow-hidden px-8 pb-8" 
         x-data="{ 
            showManualModal: false, 
            selectedId: '',
            form: {
                EQUIP_NO: '',
                WORK_ORDER: '',
                RAISED_DATE: '',
                CLOSED_DT: '',
                MAINT_TYPE: 'PM'
            }
         }">
        
        <div class="flex-1 flex flex-col min-h-0 bg-white rounded-t-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex-1 overflow-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-6 py-4 font-bold border-b bg-gray-50">No</th>
                            <th class="px-6 py-4 font-bold border-b bg-gray-50">EQUIP_NO</th>
                            <th class="px-6 py-4 font-bold border-b bg-gray-50 text-center">Rencana Tanggal PM</th>
                            <th class="px-6 py-4 font-bold border-b bg-gray-50 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($allSchedules as $key => $schedule)
                            <tr class="hover:bg-blue-50/30 transition border-b">
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $allSchedules->firstItem() + $key }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-700">
                                    {{ $schedule->EQUIP_NO }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-center">
                                    {{ \Carbon\Carbon::parse($schedule->NEXT_PM_DATE)->format('d F Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="
                                            selectedId = '{{ $schedule->id }}';
                                            form.EQUIP_NO = '{{ $schedule->EQUIP_NO }}';
                                            form.WORK_ORDER = '{{ $lastWo + 1 }}';
                                            form.RAISED_DATE = '{{ $schedule->NEXT_PM_DATE }}';
                                            form.CLOSED_DT = '{{ date('Y-m-d') }}';
                                            form.MAINT_TYPE = 'PM';
                                            showManualModal = true;
                                        " 
                                            class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-[10px] font-bold uppercase transition flex items-center gap-1 shadow-sm">
                                            Selesai
                                        </button>

                                        <form action="{{ route('next_pm.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white rounded-lg text-[10px] font-bold uppercase transition shadow-sm border border-red-100 text-black">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            @endforelse
                    </tbody>
                </table>
            </div>

            </div>

        <div x-show="showManualModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4" x-transition>
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden" @click.away="showManualModal = false">
                <form :action="'/manual-maintenance/' + selectedId" method="POST" class="flex flex-col min-h-0">
                    @csrf
                    <div class="p-6 bg-pm-primary text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg text-white">Input Histori Maintenance Selesai</h3>
                        <button type="button" @click="showManualModal = false" class="text-white text-3xl leading-none">&times;</button>
                    </div>
                    
                    <div class="p-8 overflow-y-auto grid grid-cols-1 md:grid-cols-3 gap-5 bg-gray-50 flex-1 custom-scrollbar">
                        @foreach($fieldNames as $name)
                        <div class="flex flex-col">
                            <label class="text-[10px] font-bold text-gray-500 uppercase mb-1 px-1">{{ str_replace('_', ' ', $name) }}</label>
                            
                            <input type="{{ in_array($name, ['WORK_ORDER', 'BULAN', 'TAHUN']) ? 'number' : (str_contains($name, 'DATE') || str_contains($name, '_DT') ? 'date' : 'text') }}" 
                                   name="{{ $name }}" 
                                   @if(in_array($name, ['EQUIP_NO', 'WORK_ORDER', 'RAISED_DATE', 'CLOSED_DT', 'MAINT_TYPE']))
                                        x-model="form.{{ $name }}"
                                   @endif
                                   class="border-gray-200 rounded-lg text-sm bg-white py-2 focus:ring-pm-primary shadow-sm text-black">
                        </div>
                        @endforeach
                    </div>

                    <div class="p-6 border-t bg-white flex justify-end gap-3">
                        <button type="button" @click="showManualModal = false" class="px-6 py-2 text-gray-600 font-bold border rounded-lg hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="bg-pm-primary text-white px-8 py-2 rounded-lg font-bold shadow-lg hover:bg-pm-dark transition">Simpan & Selesaikan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>