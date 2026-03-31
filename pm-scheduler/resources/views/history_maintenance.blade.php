<x-app-layout>
    <x-slot name="header">
        History Maintenance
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

    <div class="h-full flex flex-col overflow-hidden px-8 pb-8 relative"
        x-data="{ openAddMenu: false, showImportModal: false, showManualModal: false }">

        <div class="flex-none mt-8">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold shadow-sm flex justify-between items-center">
                    <span>{!! session('success') !!}</span>
                    <button @click="show = false" class="text-green-700">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div
                    class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 font-bold shadow-sm flex justify-between items-center">
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.style.display='none'" class="text-red-700">&times;</button>
                </div>
            @endif
        </div>

        <div
            class="flex-none bg-white rounded-t-xl border-x border-t border-gray-100 p-6 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Daftar Histori Maintenance</h3>
                <p class="text-xs text-gray-500 italic mt-1">Kelola histori dan update jadwal Weibull di sini.</p>
            </div>

            <div class="flex items-center gap-3 relative">
                <div class="relative">
                    <button @click="openAddMenu = !openAddMenu"
                        class="bg-pm-primary hover:bg-pm-dark text-white text-xs font-bold py-2.5 px-5 rounded-lg transition duration-300 flex items-center shadow-md active:scale-95">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Add Data
                    </button>

                    <div x-show="openAddMenu" @click.away="openAddMenu = false" x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-[100] py-2">
                        <button @click="showImportModal = true; openAddMenu = false"
                            class="w-full text-left px-4 py-2 text-xs font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Import Excel
                        </button>
                        <button @click="showManualModal = true; openAddMenu = false"
                            class="w-full text-left px-4 py-2 text-xs font-bold text-gray-700 hover:bg-green-50 hover:text-green-600 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                            Isi Manual
                        </button>
                    </div>
                </div>

                <form action="{{ route('maintenance.calculate') }}" method="POST"
                    onsubmit="return handleCalculation(event)">
                    @csrf
                    <button type="submit" id="btnCalculate"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 px-5 rounded-lg transition duration-300 flex items-center shadow-md active:scale-95">
                        <svg id="iconSpin" class="hidden animate-spin h-4 w-4 mr-2 text-white" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <span id="btnText">Update Jadwal (Weibull)</span>
                    </button>
                </form>

                <span class="text-xs font-bold px-3 py-2 bg-gray-100 text-gray-600 rounded-lg border border-gray-200">
                    TOTAL: {{ number_format($data->total()) }}
                </span>
            </div>
        </div>

        <div class="flex-1 overflow-auto bg-white border-x border-gray-100 shadow-sm min-h-0">
            <table class="min-w-full divide-y divide-gray-200 border-collapse">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th
                            class="px-4 py-4 text-left text-xs font-bold text-gray-500 uppercase border-b whitespace-nowrap bg-gray-50">
                            No</th>
                        @foreach($fieldNames as $name)
                            <th
                                class="px-4 py-4 text-left text-xs font-bold text-gray-500 uppercase border-b whitespace-nowrap bg-gray-50">
                                {{ str_replace('_', ' ', $name) }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($data as $index => $item)
                        <tr class="hover:bg-blue-50/30 transition border-b">
                            <td class="px-4 py-5 whitespace-nowrap text-sm text-gray-600 border-r text-center font-medium">
                                {{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}
                            </td>
                            @foreach($fieldNames as $name)
                                <td class="px-4 py-5 whitespace-nowrap text-sm text-gray-700 border-r">
                                    @if(str_contains($name, 'DATE') || str_contains($name, '_DT'))
                                        {{ $item->$name ? \Carbon\Carbon::parse($item->$name)->format('d/m/Y') : '-' }}
                                    @else
                                        {{ $item->$name ?? '-' }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="28" class="p-20 text-center text-gray-400 font-medium">Belum ada data tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex-none bg-gray-50 border border-gray-100 p-4 rounded-b-xl shadow-sm">
            {{ $data->links() }}
        </div>

        <div x-show="showImportModal" x-transition x-cloak
            class="fixed inset-0 z-[150] flex items-center justify-center bg-black/50 p-4">

            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden"
                @click.away="showImportModal = false">

                <div class="p-6 border-b flex justify-between items-center bg-gray-50 text-black">
                    <h3 class="font-bold text-lg text-gray-800">Import Data Maintenance</h3>
                    <button @click="showImportModal = false"
                        class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <div class="p-6">
                    <form action="{{ route('maintenance.import') }}" method="POST" enctype="multipart/form-data"
                        x-data="{ hasFile: false }">
                        @csrf

                        <div class="mb-6 relative">

                            <input type="file" name="file" x-ref="fileInput"
                                @change="hasFile = $refs.fileInput.files.length > 0" class="block w-full text-sm text-gray-800 font-medium border rounded-lg p-2 pr-12 focus:ring-pm-primary
                            
                                file:text-black file:font-semibold
                                file:bg-gray-100 file:border-0
                                file:mr-3 file:px-3 file:py-1.5 file:rounded-md
                            
                                file:hover:bg-gray-300 file:cursor-pointer
                            ">

                            <button type="button" x-show="hasFile" x-transition @click="
                                        $refs.fileInput.value = '';
                                        hasFile = false;
                                    " class="absolute right-3 top-1/2 -translate-y-1/2 
                                           w-8 h-8 flex items-center justify-center 
                                           rounded-full border border-red-500 
                                           text-red-500 text-xl font-bold
                                           transition duration-200
                                           hover:bg-red-500 hover:text-white">
                                &times;
                            </button>
                        </div>

                        <div class="flex justify-end gap-3">
                        
                            <button type="button" @click="showImportModal = false" class="px-5 py-2 font-bold rounded-lg border border-red-500 text-red-500 bg-white 
                                       transition duration-200
                                       hover:bg-red-500 hover:text-white hover:shadow-md">
                                Batal
                            </button>
                        
                            <button type="submit" :disabled="!hasFile" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold 
                                       border border-blue-600
                                       transition duration-200 shadow-md
                            
                                       hover:bg-white hover:text-blue-600 hover:border-blue-600 hover:shadow-lg
                                       active:scale-95
                            
                                       disabled:opacity-50 disabled:cursor-not-allowed">
                                Upload & Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div x-show="showManualModal" x-transition x-cloak
            class="fixed inset-0 z-[150] flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden text-black"
                @click.away="showManualModal = false">
                <form action="{{ route('maintenance.store') }}" method="POST" class="flex flex-col min-h-0 text-black">
                    @csrf
                    <div class="p-6 border-b flex justify-between items-center bg-pm-primary text-white flex-shrink-0">
                        <h3 class="font-bold text-lg text-white">Form Isi Manual Maintenance</h3>
                        <button type="button" @click="showManualModal = false"
                            class="text-white text-2xl hover:opacity-75 transition">&times;</button>
                    </div>
                    <div
                        class="p-8 overflow-y-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 bg-gray-50 flex-1 min-h-0 text-black">
                        @foreach($fieldNames as $name)
                            <div class="flex flex-col">
                                <label
                                    class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1 px-1">{{ str_replace('_', ' ', $name) }}</label>
                                <input
                                    type="{{ in_array($name, ['WORK_ORDER', 'BULAN', 'TAHUN']) ? 'number' : (str_contains($name, 'DATE') || str_contains($name, '_DT') ? 'date' : 'text') }}"
                                    name="{{ $name }}"
                                    class="border-gray-200 rounded-lg text-sm focus:ring-pm-primary bg-white shadow-sm py-2 text-black">
                            </div>
                        @endforeach
                    </div>
                    <div class="p-6 border-t bg-white flex justify-end gap-3 flex-shrink-0 rounded-b-2xl">
                        <button type="button" @click="showManualModal = false"
                            class="px-6 py-2 text-gray-600 font-bold border rounded-lg hover:bg-gray-100 transition">Batal</button>
                        <button type="submit"
                            class="bg-pm-primary text-white px-8 py-2 rounded-lg font-bold shadow-lg hover:bg-pm-dark transition">Simpan
                            Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function handleCalculation(e) {
            if (!confirm('Sistem akan menghitung ulang jadwal berdasarkan data histori. Lanjutkan?')) return false;
            const btn = document.getElementById('btnCalculate');
            const icon = document.getElementById('iconSpin');
            const text = document.getElementById('btnText');
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            icon.classList.remove('hidden');
            text.innerText = 'Updating...';
            return true;
        }
    </script>
</x-app-layout>