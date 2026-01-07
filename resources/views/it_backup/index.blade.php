<style>
    .dt-paging {
        padding-top: 1em;
    }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-black leading-tight">
                    IT Backup
                </h2>
                <p class="text-black text-sm mt-1">Monitor and manage backups logs</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-800 text-sm font-medium rounded-lg shadow hover:bg-gray-200 transition">
                    🏠 Dashboard
                </a>

                {{-- ✅ Add Record button that opens modal --}}
                <button id="openModalBtn"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition">
                    ➕ Add Record
                </button>

                <a href="{{ route('module.backup.records') }}"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg shadow hover:bg-green-700 transition">
                    📋 View Records
                </a>
            </div>
        </div>
    </x-slot>


    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ✅ Success Alert --}}
            @if (session('success'))
                <div id="success-alert"
                    class="mb-6 bg-green-100 text-green-800 border border-green-200 px-4 py-3 rounded-md text-center font-medium shadow-sm transition-opacity duration-500">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($backups->isEmpty())
                <div class="text-center py-20">
                    <p class="text-black text-lg">No backup records found.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($backups as $temp)
                        @php
                            $before = floatval($temp->disk_size_before);
                            $after = floatval($temp->disk_size_after);
                            $available = $before - $after; // Remaining size
                            $maxValue = max($before, $after, 1);

                            $beforePercent = ($before / $maxValue) * 100;
                            $afterPercent = ($after / $maxValue) * 100;
                            $availablePercent = $before > 0 ? ($available / $before) * 100 : 0;
                        @endphp

                        <div
                            class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200 hover:shadow-2xl transition-all duration-500 group relative overflow-hidden">

                            {{-- Decorative gradient overlay --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-blue-50 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-700 pointer-events-none">
                            </div>

                            {{-- Header --}}
                            <div class="relative z-10">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-black">
                                        {{ $temp->drive_name }}
                                    </h3>
                                    <span class="text-xs font-medium bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                        Backup by {{ $temp->backup_by }}
                                    </span>
                                </div>

                                {{-- Disk Size Before --}}
                                <div class="mb-5">
                                    <div class="flex justify-between items-center mb-2">
                                        <p class="text-black text-sm font-medium">Disk Size Before</p>
                                        <p class="text-black text-sm font-semibold">
                                            {{ $temp->disk_size_before }} GB
                                        </p>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                        <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-3 rounded-full transition-all duration-700"
                                            style="width: {{ $beforePercent }}%">
                                        </div>
                                    </div>
                                </div>

                                {{-- Disk Size After --}}
                                <div class="mb-5">
                                    <div class="flex justify-between items-center mb-2">
                                        <p class="text-black text-sm font-medium">Disk Size After Backup</p>
                                        <p class="text-black text-sm font-semibold">
                                            {{ $temp->disk_size_after }} GB
                                        </p>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                        <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-3 rounded-full transition-all duration-700"
                                            style="width: {{ $afterPercent }}%">
                                        </div>
                                    </div>
                                </div>

                                {{-- ✅ Available Balance --}}
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <p class="text-black text-sm font-medium">Available Balance</p>
                                        <p class="text-black text-sm font-semibold">
                                            {{ number_format($available, 2) }} GB
                                        </p>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                        <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 h-3 rounded-full transition-all duration-700"
                                            style="width: {{ $availablePercent }}%">
                                        </div>
                                    </div>
                                </div>

                                {{-- Comparison --}}
                                <div class="mt-4 text-right">
                                    <span class="text-sm text-black italic">
                                        {{ number_format($afterPercent, 1) }}% used —
                                        {{ number_format($availablePercent, 1) }}% free
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes fillbar {
            0% {
                width: 0;
            }

            100% {
                width: var(--target-width);
            }
        }
    </style>







    {{-- ✅ Modal --}}
    <div id="addRecordModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 w-full max-w-md">
            <h2 class="text-lg font-semibold text-black-800 dark:text-black-100 mb-4">
                Add Backup Record
            </h2>

            <form method="POST" action="{{ route('module.backup.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm mb-1">Backup Drive Name</label>
                    <select name="drive_name" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Select Room --</option>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Friday-1">Friday-1</option>
                        <option value="Friday-2">Friday-2</option>
                        <option value="Friday-3">Friday-3</option>
                        <option value="Friday-4">Friday-4</option>

                    </select>
                </div>


                <div class="mb-4">
                    <label class="block text-gray-700 text-sm mb-1">Backup By</label>
                    <select name="backup_by" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Select Room --</option>
                        <option value="Philip Magistrado">Philip Magistrado</option>
                        <option value="Keiven Calang">Keiven Calang</option>
                        <option value="Rod Russel Panganiban">Rod Russel Panganiban</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm mb-1">Disk Size Before:</label>
                    <input type="text" name="disk_size_before" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm mb-1">Disk Size After:</label>
                    <input type="text" name="disk_size_after" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- {{-- ✅ Date Picker Field with Calendar Icon --}}
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm mb-1">Backup Date</label>

                <div class="relative">
                    {{-- 📅 Calendar Icon --}}
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>

                    {{-- 📆 Input Field --}}
                    <input id="backup_date" type="text" name="backup_date" required
                        placeholder="Select date"
                        class="w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div> -->


                <div class="flex justify-end gap-2">
                    <button type="button" id="closeModalBtn"
                        class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>


{{-- ✅ Flatpickr CDN (MUST be loaded before script) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


{{-- ✅ JS --}}
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // --- Modal handling ---
        const modal = document.getElementById('addRecordModal');
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const form = modal.querySelector('form');

        openModalBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            form.reset();
        }

        closeModalBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // --- ✅ Flatpickr Initialization ---
        flatpickr("#backup_date", {
            dateFormat: "Y-m-d",
            maxDate: "today",
            altInput: true,
            altFormat: "F j, Y",
            allowInput: true
        });
    });
</script>
