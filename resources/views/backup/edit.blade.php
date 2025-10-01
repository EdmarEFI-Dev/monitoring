<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add/Edit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form class="form-control m-3" action="{{ route('module.temperature.index') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="temperature" class="form-label">Temperature</label>
                                    <input type="text" class="form-control" name="temperature" id="temperature">
                                </div>
                                <div class="col-md-6">
                                    <label for="RoomCode" class="form-label">Room Code</label>
                                    <input type="text" class="form-control" name="room_code" id="RoomCode">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="image" class="form-label">Attached image</label>
                                    <input type="file" class="form-control" name="image" accept="png/jpg/jpeg"
                                        id="image">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <button class="btn btn-md btn-outlne-success">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
