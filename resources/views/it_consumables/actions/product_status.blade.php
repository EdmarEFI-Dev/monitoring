<form id="productStatusForm" action="{{ route('store_product_status') }}" method="POST">
    @csrf
    <div>
        <input type="text" name="hide_id" id="hide_id" value="{{ old('hide_id', session('data.id')) }}" class="hidden" readonly>
    </div>
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label for="product_status_name">Product Status Name</label>
                <input type="text" name="product_status_name" id="product_status_name" class="form-control" value="{{ old('product_status_name', session('data.name')) }}">
                @error('product_status_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-6">
            <label for="hide" class="label-hide">hide</label><br />
            <button onclick="document.getElementById('productStatusForm').submit()" class="btn btn-primary"><i class="bi bi-file-earmark-plus-fill mr-2"></i>{{ session('data.id') ? 'Update' : 'Add' }}</button>
        </div>
    </div>
</form>
<div class="card mt-3">
    <div class="card-body scroll">
        <table class="table table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Status Name</th>
                    <th>Created_at</th>
                    <th>Updated_at</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_gather as $data)
                    <tr>
                        <td>{{ $data->id }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ date_formated($data->created_at) }}</td>
                        <td>{{ date_formated($data->updated_at) }}</td>
                        <td><a href="{{ route('product_status_edit', $data->id) }}"><button class="btn btn-warning"><i class="bi bi-pencil-square"></i></button></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>