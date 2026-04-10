@include('master')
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
        /* .modal {

            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.45);
            z-index: 50;
            padding: 1rem;
        } */

        /* .modal.show {
            display: flex;
        } */

        /* .modal-content {
            background: #fff;
            border-radius: 1.25rem;
            width: 100%;
            max-width: 420px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.25s ease-in-out;
            max-height: 90vh;
            overflow-y: auto;
        } */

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

        /* .modal-content input,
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
        } */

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

            /* .modal-content {
                width: 100%;
                max-width: 95%;
                padding: 1rem;
            } */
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
                IT Consumables
            </h2>
            <p class="text-gray-600 text-sm mt-1 italic" style="font-style: italic !important;">
                Real-time monitoring of IT Consumables readings
            </p>
        </div>

        <div class="action-buttons">
            <a href="{{ route('dashboard') }}" class="action-btn btn-dashboard">🏠 Dashboard</a>
            @if ($main_tab == 1)
                <button id="openModalBtn" onclick="sanitize('emp')" class="action-btn btn-add">➕ Add
                    {{ 'Employee' }}</button>
            @elseif ($main_tab == 2)
                <button id="openModalBtn" onclick="showModalAdd()" class="action-btn btn-add">➕ Add
                    {{ 'Product' }}</button>
            @else
                <button id="openModalBtn" onclick="sanitize()" class="action-btn btn-add">➕ Add
                    {{ 'Request' }}</button>
            @endif
            <!-- <a href="" class="action-btn btn-view">📋 View Records</a> -->
            @if ($main_tab == 1 && $user->role == 'admin')
                <button class="action-btn btn-view" onclick="sanitize('file')"><i
                        class="bi bi-database-fill-up"></i>Import Employees</button>
            @endif
            @if ($main_tab == 2 && $user->role == 'admin')
                <a href="{{ route('actions') }}" class="action-btn btn-view"><i class="bi bi-house-gear-fill"></i> Admin
                    Settings</a>
            @endif

            <!-- <button onclick="openModalBtn" class="action-btn btn-add">Actions</button> -->
        </div>
    </x-slot>

    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="col-4 mb-3">
                    <ul class="custom_main_tab">
                        <li class="{{ $main_tab == 1 ? 'tab-layout btn-active' : 'tab-layout btn-deactive' }}">
                            <!-- <button class="btn btn-primary">Dashboard</button> -->
                            <a href="{{ route('select_main_tab', 1) }}">Employees</a>
                        </li>
                        <li class="{{ $main_tab == 2 ? 'tab-layout btn-active' : 'tab-layout btn-deactive' }}">
                            <a href="{{ route('select_main_tab', 2) }}">Products</a>
                        </li>
                        @if ($user->role == 'admin')
                            <li class="{{ $main_tab == 3 ? 'tab-layout btn-active' : 'tab-layout btn-deactive' }}">
                                <a href="{{ route('select_main_tab', 3) }}">Procurements</a>
                            </li>
                        @endif
                    </ul>
                </div>
                <div class="indexCont">
                    <div class="card">
                        @if ($main_tab == 1)
                            <div class="employeeCont">
                                @include('it_consumables.employee')
                            </div>
                        @endif
                        @if ($main_tab == 2)
                            <div class="productCont">
                                @include('it_consumables.product')
                            </div>
                        @endif
                        @if ($main_tab == 3)
                            <div class="procurementCont">
                                <div id="app" data-products='@json($get_products)'></div>
                                <div id="request" data-request='@json($request_list)'></div>
                                @include('it_consumables.procurement')
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@include('footer')
<!-- Methods -->
@if ($main_tab == 2)
    @include('it_consumables.functions.product_function')
@elseif($main_tab == 3)
    @include('it_consumables.functions.procurement_function')
@endif
@if ($main_tab == 1)
    @include('it_consumables.functions.employee_function')
@endif

<!-- Data table -->
@include('dataTable.data_table');
