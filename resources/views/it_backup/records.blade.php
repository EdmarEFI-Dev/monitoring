<x-app-layout>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #111827;
        }

        /* --- Fixed Header --- */
        .fixed-header {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* --- Page Header --- */
        .page-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .page-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            font-style: italic;
            color: #1f2937;
            letter-spacing: 0.5px;
        }

        .page-header p {
            font-size: 0.9rem;
            font-style: italic;
            color: #6b7280;
        }

        /* --- Action Buttons --- */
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
            gap: 0.4rem;
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .btn-dashboard {
            background: #f3f4f6;
            color: #111827;
        }

        .btn-dashboard:hover {
            background: #e5e7eb;
        }

        .btn-refresh {
            background: #2563eb;
            color: white;
        }

        .btn-refresh:hover {
            background: #1e40af;
        }

        /* --- Main Layout --- */
        .content-wrapper {
            padding-top: 3rem;
            /* reduced from 7rem */
            padding-bottom: 2rem;
            padding-left: 1rem;
            padding-right: 1rem;
            background-color: #fff;
            min-height: 100vh;
        }

        @media (min-width: 640px) {
            .content-wrapper {
                padding-top: 1rem;
                /* reduced from 8rem */
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        /* --- Filter Section --- */
        .filter-section {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        @media (min-width: 640px) {
            .filter-section {
                flex-direction: row;
                justify-content: flex-end;
                align-items: center;
            }
        }

        .filter-section input,
        .filter-section select,
        .filter-section button {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            width: 100%;
        }

        .filter-section button {
            background: #2563eb;
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .filter-section button:hover {
            background: #1e40af;
        }

        @media (min-width: 640px) {

            .filter-section input,
            .filter-section select,
            .filter-section button {
                width: auto;
            }
        }

        /* --- Table Styling --- */
        .table-container {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
            margin-top: 2rem;
            padding: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            padding: 0.75rem 1rem;
            text-align: left;
            font-size: 0.9rem;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background-color: #f9fafb;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #6b7280;
        }

        .temp-value {
            font-weight: 700;
            color: #2563eb;
        }

        .no-records {
            text-align: center;
            padding: 1.5rem;
            color: #9ca3af;
            font-size: 0.9rem;
        }

        /* --- Mobile Table Scroll --- */
        @media (max-width: 640px) {
            .table-container {
                border-radius: 0.75rem;
                padding: 0.75rem;
            }

            th,
            td {
                font-size: 0.8rem;
                padding: 0.6rem;
            }
        }

        /* --- Footer --- */
        footer {
            text-align: center;
            margin-top: 2.5rem;
            color: #6b7280;
            font-size: 0.85rem;
        }

        footer p {
            margin: 0.25rem 0;
        }

        footer strong {
            font-weight: 600;
        }

        footer em {
            font-style: italic;
        }
    </style>

    <x-slot name="header">
        <div class="fixed-header p-4">
            <div class="page-header">
                <h2>🌡️ <strong><em>All Backup Records</em></strong></h2>
                <p><em>Monitor all IT backup logs in one view</em></p>
            </div>

            <div class="action-buttons">
                <a href="{{ route('dashboard') }}" class="action-btn btn-dashboard">🏠 Dashboard</a>
                <a href="{{ route('module.backup.index') }}" class="action-btn btn-refresh">⬅ Back to Menu</a>
            </div>
        </div>
    </x-slot>

    <div class="content-wrapper">
        <div class="max-w-7xl mx-auto">
            <!-- Filter Section -->
            <form method="GET" action="{{ route('module.backup.records') }}" class="filter-section">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search room...">
                <select name="room">
                    <option value="">Drive Name</option>
                    <option value="Monday" @selected(request('room') == 'Monday')>Monday
                    </option>
                    <option value="Tuesday" @selected(request('room') == 'Tuesday')>Tuesday
                    </option>
                    <option value="Wednesday" @selected(request('room') == 'Wednesday')>Wednesday
                    </option>
                    <option value="Thursday" @selected(request('room') == 'Thursday')>Thursday
                    </option>
                    <option value="Friday" @selected(request('room') == 'Friday')>Friday
                    </option>
                    <option value="Friday - 1" @selected(request('room') == 'Friday - 1')>Friday - 1
                    </option>
                    <option value="Friday - 2" @selected(request('room') == 'Friday - 2')>Friday - 2
                    </option>
                    <option value="Friday - 3" @selected(request('room') == 'Friday - 3')>Friday - 3
                    </option>
                    <option value="Friday - 4" @selected(request('room') == 'Friday - 4')>Friday - 4
                    </option>
                </select>

                <select name="backup_by">
                    <option value="">Back Up By</option>
                    <option value="Philip Magistrado" @selected(request('backup_by') == 'Philip Magistrado')>Philip Magistrado
                    </option>
                    <option value="Rod Russel Panganiban" @selected(request('backup_by') == 'Rod Russel Panganiban')>Rod Russel Panganiban
                    </option>
                    <option value="Keiven Calang" @selected(request('backup_by') == 'Keiven Calang')>Keiven Calang
                    </option>
                </select>
                <button type="submit">Apply</button>
            </form>

            <!-- Table -->
            <div class="table-container mt-6">
                <table>
                    <thead>
                        <tr>
                            <th>Driver Name</th>
                            <th>Backup By</th>
                            <th>Disk Size Before</th>
                            <th>Disk Size After</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($backups as $temp)
                            <tr>
                                <td>{{ $temp->drive_name }}</td>
                                <td>{{ $temp->backup_by }}</td>
                                <td class="temp-value">{{ $temp->disk_size_before }}</td>
                                <td class="temp-value">{{ $temp->disk_size_after }}</td>
                                <td>{{ $temp->created_at->format('m/d/Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="no-records">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
