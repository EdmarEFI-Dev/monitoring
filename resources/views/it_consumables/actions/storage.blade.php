<form id="storageForm" action="{{ route('store_storage') }}" method="POST">
    @csrf
    <div>
        <input type="text" name="hide_id" id="hide_id" class="hidden" value="{{ old('hide_id', session('data.id')) }}" readonly>
    </div>
    <div class="row">
        <div class="col-3">
            <div class="form-group">
                <label for="storage_name">Storage Name</label>
                <input type="text" name="storage_name" id="storage_name" class="form-control" value="{{ old('storage_name', session('data.name')) }}">
                @error('storage_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                <label for="storage_type_id">Storage Type</label>
                <select name="storage_type_id" id="storage_type_id" class="form-control" value="{{ old('storage_type_id', ) }}">
                    <option class="opt_select" value="">----Select----</option>
                    @foreach ($storage_type as $type)
                        <option value="{{ $type->id }}" 
                        @if(session('data.storage_type_id') == $type->id)
                            selected
                        @endif
                    >{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('storage_type_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                <label for="storage_row">Row</label>
                <input type="number" name="storage_row" id="storage_row" class="form-control" value="{{ old('storage_row', session('data.rows')) }}">
                @error('storage_row')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                <label for="storage_col">Column</label>
                <input type="number" name="storage_col" id="storage_col" class="form-control" value="{{ old('storage_col', session('data.columns')) }}">
                @error('storage_col')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="d-flex justify-content-end mt-3 mb-2">
            <button onclick="document.getElementById('storageForm').submit()" class="btn btn-primary"><i class="bi bi-file-earmark-plus-fill mr-2"></i> {{ session('data.id') ? 'Update':'Add' }}</button>
        </div>
    </div>
</form>
    <div class="card">
        <div class="card-body">
            <table class="table table">
                <thead>
                    <th>ID</th>
                    <th>Storage Name</th>
                    <th>Storage Type</th>
                    <th>Rows</th>
                    <th>Columns</th>
                    <th>Created_at</th>
                    <th>Update_at</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    @foreach ($data_gather as $data)
                        <tr>
                            <td>{{ $data->id }}</td>
                            <td>{{ $data->name }}</td>
                            <td>{{ $data->storage_type_name }}</td>
                            <td>{{ $data->rows }}</td>
                            <td>{{ $data->columns }}</td>
                            <td>{{ date_formated($data->created_at) }}</td>
                            <td>{{ date_formated($data->updated_at)  }}</td>
                            <td><a href="{{ route('storage_edit', $data->id) }}"><button class="btn btn-warning"><i class="bi bi-pencil-square"></i></button></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
