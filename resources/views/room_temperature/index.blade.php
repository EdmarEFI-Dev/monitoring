<style>
    .dt-paging {
        padding-top: 1em;
    }
</style>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Room Temperature') }}
        </h2>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-dark dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="d-flex justify-content-end pt-4 pe-4">
                    <a href="{{ route('module.temperature.edit') }}" class="btn btn-outline-primary align-self-end">Create
                        new</a>
                </div>

                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <table class="table table-dark table-bordered" id="myTable">
                        <thead>
                            <th class="align-middle text-center">Room code</th>
                            <th class="align-middle text-center">Temperature</th>
                            <th class="align-middle text-center">Date</th>
                            <th class="align-middle text-center">Update by</th>
                            @if (auth()->user()->role == 'admin')
                                <th class="align-middle text-center">Action</th>
                            @endif
                        </thead>
                        <tbody>
                            @isset($temps)
                                @foreach ($temps as $temp)
                                    <tr>
                                        <td class="align-middle text-center">{{ $temp->room_code }}</td>
                                        <td class="align-middle text-center">{{ $temp->temperature }}</td>
                                        <td class="align-middle text-center">{{ $temp->created_at }}</td>
                                        <td class="align-middle text-center">{{ $temp->user->name }}</td>
                                        @if (auth()->user()->role == 'admin')
                                            <a href="{{ route('module.temperature.edit', $temp->id) }}">Edit</a>
                                        @endif
                                    </tr>
                                @endforeach
                            @endisset

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
    });
</script>
