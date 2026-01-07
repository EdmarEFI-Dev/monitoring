{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    {{-- don't display default header slot --}}
    <x-slot name="header"></x-slot>

    <style>
        html,
        body {
            overflow-x: hidden;
        }


        /* background like your screenshot */
        .page-bg {
            background: linear-gradient(to bottom right, #f0f6ff, #e6e9fb);
        }

        .dashboard-card {
            width: 18rem;
            height: 11rem;
            border-radius: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.18s ease, box-shadow 0.25s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.22);
        }

        .dashboard-title {
            color: #4533d6;
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 3rem;
            text-align: center;
        }

        /* small gap for bootstrap flex */
        .cards-row {
            gap: 2rem;
        }
    </style>

    <div class="container-fluid p-0 m-0">
        <div class="dashboard-title">IT Tracker Dashboard</div>

        <div class="d-flex flex-wrap justify-content-center cards-row">
            <!-- IT Room Temperature -->
            <div class="dashboard-card bg-danger m-2">
                <div class="text-center mb-3">IT Room Temperature</div>
                <a href="{{ route('module.temperature.index') }}" class="btn btn-lg btn-light">Open</a>
            </div>

            <!-- IT Backup -->
            <div class="dashboard-card" style="background:#ffb600;" role="button">
                <div class="text-center mb-3">IT Backup</div>
                <a href="{{ route('module.backup.index') }}" class="btn btn-lg btn-light">Open</a>
            </div>

            <!-- IT Consumables Inventory -->
            <div class="dashboard-card" style="background:#145b67;">
                <div class="text-center mb-3">IT Consumables Inventory</div>
                <a href="{{ route('module.consumables.index') }}" class="btn btn-lg btn-light">Open</a>
            </div>
        </div>
    </div>
</x-app-layout>
