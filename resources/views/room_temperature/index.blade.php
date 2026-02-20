<x-app-layout>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #111827;
            margin: 0;
            padding-bottom: 90px;
        }

        /* ===== Header Buttons ===== */
        .action-buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        @media (min-width: 640px) {
            .action-buttons {
                flex-direction: row;
                gap: 1rem;
            }
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1.6rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            text-decoration: none;
            width: 90%;
            max-width: 220px;
        }

        @media (min-width: 640px) {
            .action-btn {
                width: auto;
            }
        }

        .btn-dashboard {
            background: #f3f4f6;
            color: #111827;
        }

        .btn-dashboard:hover {
            background: #e5e7eb;
        }

        .btn-add {
            background: #2563eb;
            color: white;
        }

        .btn-add:hover {
            background: #1e40af;
        }

        .btn-view {
            background: #16a34a;
            color: white;
        }

        .btn-view:hover {
            background: #15803d;
        }

        /* ===== Temperature Cards ===== */
        .temperature-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1.5rem;
            padding: 0 1rem;
        }

        .temperature-card {
            background: #ffffff;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
            width: 100%;
            max-width: 280px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .temperature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .temperature-card h3 {
            font-weight: 600;
            color: #1e293b;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .temp-date {
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 0.75rem;
            display: block;
        }

        .temp-value {
            font-size: 2.4rem;
            font-weight: 800;
            color: #2563eb;
            margin-bottom: 0.25rem;
        }

        .temperature-card hr {
            border: none;
            height: 1px;
            background: #e5e7eb;
            margin: 0.5rem 0 0.75rem;
        }

        .temperature-card img {
            border-radius: 0.75rem;
            width: 100%;
            max-width: 240px;
            height: auto;
            margin: 0.25rem auto 0.5rem;
            object-fit: cover;
            display: block;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .temp-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f3f4f6;
            border-radius: 0.75rem;
            padding: 0.6rem 0.8rem;
            margin-top: 0.8rem;
            font-size: 0.85rem;
            color: #1e3a8a;
        }

        .temp-stats div {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-weight: 500;
        }

        /* ===== Modal ===== */
        .modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.45);
            z-index: 50;
            padding: 1rem;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: #fff;
            border-radius: 1.25rem;
            width: 100%;
            max-width: 420px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.25s ease-in-out;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.96);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-content input,
        .modal-content select {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.6rem;
            border-radius: 0.5rem;
            border: 1px solid #d1d5db;
            font-size: 0.9rem;
        }

        .modal-content button {
            border-radius: 0.5rem;
            font-weight: 500;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-cancel:hover {
            background: #d1d5db;
        }

        .btn-save {
            background: #2563eb;
            color: white;
        }

        .btn-save:hover {
            background: #1e40af;
        }

        /* ===== Fixed Footer ===== */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #6b7280;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.04);
        }

        footer span {
            font-weight: 600;
            color: #2563eb;
        }

        /* ================= MOBILE RESPONSIVE FIX ================= */
        @media (max-width: 640px) {
            .temperature-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 0 0.5rem;
            }

            .temperature-card {
                width: 100%;
                max-width: 100%;
                padding: 1rem;
            }

            .temp-value {
                font-size: 2rem;
            }

            .temperature-card img {
                max-width: 100%;
                height: auto;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }

            .action-btn {
                width: 100%;
                max-width: none;
            }

            footer {
                font-size: 0.75rem;
                padding: 0.6rem;
            }

            .modal-content {
                width: 100%;
                max-width: 95%;
                padding: 1rem;
            }
        }

        /* For tablets */
        @media (min-width: 641px) and (max-width: 1024px) {
            .temperature-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.25rem;
            }

            .temperature-card {
                max-width: 100%;
            }
        }
    </style>

    <x-slot name="header">
        <div class="text-center">
            <h2 class="font-semibold italic text-2xl text-gray-900 leading-tight" style="font-style: italic !important;">
                IT Room Temperature
            </h2>
            <p class="text-gray-600 text-sm mt-1 italic" style="font-style: italic !important;">
                Real-time monitoring of IT room temperature readings
            </p>
        </div>

        <div class="action-buttons">
            <a href="{{ route('dashboard') }}" class="action-btn btn-dashboard">🏠 Dashboard</a>
            <button id="openModalBtn" class="action-btn btn-add">➕ Add Record</button>
            <a href="{{ route('module.temperature.records') }}" class="action-btn btn-view">📋 View Records</a>
        </div>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-white min-h-screen">
        @if (session('success'))
            <div id="success-alert"
                class="mb-6 bg-green-100 text-green-800 border border-green-200 px-4 py-3 rounded-lg text-center font-medium shadow-sm">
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

        @if ($temperatures->isEmpty())
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg">No temperature records found.</p>
            </div>
        @else
            <div class="temperature-grid">
                @foreach ($temperatures as $temp)
                    <div class="temperature-card">
                        <h3>{{ $temp->room_code }}</h3>
                        <span class="temp-date">{{ $temp->created_at->format('M d, Y') }}</span>
                        <p class="temp-value">{{ $temp->temperature }}°C</p>

                        <hr>

                        @if ($temp->image_path)
                            <a href="{{ asset($temp->image_path) }}" target="_blank">
                                <img src="{{ asset($temp->image_path) }}" alt="Room Image">
                            </a>
                        @endif

                        <div class="temp-stats">
                            <div>🌡️ Min: <strong>{{ $temp->temperature }}°C</strong></div>
                            <div>🔥 Max: <strong>{{ $temp->temperature }}°C</strong></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal --}}
    <div id="addRecordModal" class="modal">
        <div class="modal-content">
            <h2 class="text-lg font-semibold text-center text-gray-800">Add Temperature Record</h2>
            <form method="POST" action="{{ route('module.temperature.store') }}" enctype="multipart/form-data"
                class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-gray-700 text-sm mb-1">Room</label>
                    <select name="room_code" required>
                        <option value="">-- Select Room --</option>
                        <option value="Server Room - FCU S9-01">Server Room FCU S9-01</option>
                        <option value="Server Room - FCU S10-01">Server Room FCU S10-01</option>
                        <option value="IDF Room - FCU S11-01">IDF Room FCU S11-01</option>
                        <option value="IDF Room - FCU S12-01">IDF Room FCU S12-01</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm mb-1">Temperature (°C)</label>
                    <input type="number" name="temperature" step="0.1" required>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm mb-1">Attach Image (optional)</label>
                    <input type="file" name="image">
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-2 pt-2">
                    <button type="button" id="closeModalBtn" class="btn-cancel px-4 py-2">Cancel</button>
                    <button type="submit" class="btn-save px-4 py-2">Save</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        © {{ date('Y') }} Esquire Financing Inc.<br>
        Designed & Developed by <span>John Kenneth Martin Wagan</span>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById('addRecordModal');
            const openBtn = document.getElementById('openModalBtn');
            const closeBtn = document.getElementById('closeModalBtn');
            const form = modal.querySelector('form');

            openBtn.addEventListener('click', () => modal.classList.add('show'));
            const closeModal = () => {
                modal.classList.remove('show');
                form.reset();
            };
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });

            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.transition = 'opacity 0.5s';
                    successAlert.style.opacity = '0';
                    setTimeout(() => location.reload(), 600);
                }, 1500);
            }
        });
    </script>
</x-app-layout>
