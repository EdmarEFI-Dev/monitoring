<div class="row">
    <div class="col-6">
        <form id="myForm" action="{{ route('store_storage_type') }}" method="POST">
            @csrf
            <div>
                <input type="text" name="hide_id" id="hide_id" value="{{ old('hide_id', session('data.id')) }}" class="hidden" readonly>
            </div>
            <div class="form-group">
                <label for="storage_type">Storage Type Name</label>
                <input type="text" name="storage_type" id="storage_type" class="form-control" value="{{ old('storage_type', session('data.name')) }}">
                @error('storage_type')
                    <div class="text-danger" >{{ $message }}</div>
                @enderror
            </div>
        </form>
    </div>
    <div class="col-6">
        <div class="form-group">
            <label for="" class="label-hide">hide</label><br>
            <button onclick="document.getElementById('myForm').submit()" class="btn btn-primary"><i class="bi bi-file-earmark-plus-fill mr-2"></i>{{ session('data.id') ? 'Update' : 'Add' }}</button>
        </div>
    </div>
    <!-- Table -->
        <div class="card mt-3">
        <div class="card-body">
            <table class="table table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Storage Type Name</th>
                        <th>Created_At</th>
                        <th>Updated_At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data_gather as $data)
                        <tr>
                            <td>{{ $data->id }}</td>
                            <td>{{  $data->name }}</td>
                            <td>{{  date('Y-m-d', strtotime($data->created_at)) }}</td>
                            <td>{{ date('Y-m-d', strtotime($data->updated_at)) }}</td>
                            <td><a href="{{ route('module.it_consumables.action.storagetype_edit', $data->id) }}"><button class="btn btn-warning"><i class="bi bi-pencil-square"></i></button></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- pagination -->
            <!-- <div class="d-flex justify-content-center">
                <button class="btn btn-primary btn-sm">1</button><p>{{ '<.....>' }}</p><button class="btn btn-primary btn-sm">100</button>
            </div> -->
    </div>
</div>