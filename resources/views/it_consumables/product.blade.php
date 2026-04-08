    <div class="card p-3 mb-5">
        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <label for="0">Storage</label>
                    <select name="storage" id="storage" class="form-control" onchange="filterStorage()"
                        aria-label="Default select example">
                        <option value="0">--All--</option>
                        @foreach ($get_storages as $data)
                            <option @if ($filter_storage == $data->id) selected @endif value="{{ $data->id }}">
                                {{ $data->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label for="">Brand</label>
                    <select name="brand" id="brand" class="form-control" onchange="filterBrand()">
                        <option value="0">--All--</option>
                        @foreach ($get_brands as $data)
                            <option value="{{ $data->id }}" @if ($filter_brand == $data->id) selected @endif
                                value="{{ $data->id }}">{{ $data->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label for="">Product Category</label>
                    <select name="product_cat" id="product_cat" class="form-control" onchange="filterProdCat()">
                        <option value="0">--All--</option>
                        @foreach ($get_prod_cat as $data)
                            <option @if ($filter_product_cat == $data->id) selected @endif value="{{ $data->id }}">
                                {{ $data->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="p-1">
        <table id="myTable" class="display">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Room</th>
                    <th>Brand</th>
                    <th>Product Category</th>
                    <th>Added By</th>
                    <th>Total</th>
                    <th>In Used</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $data)
                    <tr>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->description }}</td>
                        <td>{{ $data->store_house->name }}</td>
                        <td>{{ $data->brand->name }}</td>
                        <td>{{ $data->product_category->name }}</td>
                        <td>{{ $data->user->name }}</td>
                        <td>{{ $data->qty }}</td>
                        <td>{{ $data->in_used }}</td>
                        <td>
                            @if ($user->role == 'admin')
                                <a href="{{ route('edit_product', $data->id) }}" class="btn btn-warning"><i
                                        class="bi bi-pencil-square"></i></a>
                            @endif
                            <a href="{{ route('assign_item', $data->id) }}" class="btn btn-success"><i
                                    class="bi bi-person-lines-fill"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Product Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
                <form id="consForm" action="{{ route('store_product') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="text" name="hide_id" id="hide_id"
                            value="{{ old('hide_id', session('fetch_product.id')) }}" class="hidden">
                        <div class="form-group">
                            <label for="store_house_id">Storage</label>
                            <select name="store_house_id" id="store_house_id" class="form-control"
                                value="{{ old('store_house_id', session('fetch_product.store_house_id')) }}">
                                <option value="">--Select---</option>
                                @foreach ($get_storages as $data)
                                    <option value="{{ $data->id }}"
                                        @if (session('fetch_product.store_house_id') == $data->id) selected @endif>{{ $data->name }}</option>
                                @endforeach
                            </select>
                            <div class="error" data-error="store_house_id"></div>
                        </div>
                        <div class="form-group">
                            <label for="brand_id">Brand</label>
                            <select name="brand_id" id="brand_id" class="form-control"
                                value="{{ old('brand_id', session('fetch_product.brand_id')) }}">
                                <option value="">--Select---</option>
                                @foreach ($get_brands as $data)
                                    <option value="{{ $data->id }}"
                                        @if (session('fetch_product.brand_id') == $data->id) selected @endif>{{ $data->name }}</option>
                                @endforeach
                            </select>
                            <div class="error" data-error="brand_id"></div>
                        </div>
                        <div class="form-group">
                            <label for="prod_cat_id">Product Category</label>
                            <select name="prod_cat_id" id="prod_cat_id" class="form-control"
                                value="{{ old('prod_cat_id', session('fetch_product.product_cat_id')) }}">
                                <option value="">--Select---</option>
                                @foreach ($get_prod_cat as $data)
                                    <option value="{{ $data->id }}"
                                        @if (session('fetch_product.product_cat_id') == $data->id) selected @endif>{{ $data->name }}</option>
                                @endforeach
                            </select>
                            <div class="error" data-error="prod_cat_id"></div>
                        </div>
                        <div class="form-group">
                            <label for="prod_name">Product Name</label>
                            <input type="text" name="prod_name" id="prod_name" class="form-control"
                                value="{{ old('prod_name', session('fetch_product.name')) }}">
                            <div class="error" data-error="prod_name"></div>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" row="5" class="form-control">{{ old('description', session('fetch_product.description')) }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal()" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="exampleModalAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Product Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"></span>
                    </button>
                </div>

                <form id="consFormAdd" action="{{ route('store_product') }}" method="POST">
                    @csrf

                    <div class="modal-body">

                        <input type="hidden" name="hide_id" id="hide_id" class="hidden">

                        <!-- Storage -->
                        <div class="form-group">
                            <label for="store_house_id">Storage</label>
                            <select name="store_house_id" id="store_house_id" class="form-control">
                                <option value="">--Select---</option>
                                @foreach ($get_storages as $data)
                                    <option value="{{ $data->id }}">{{ $data->name }}</option>
                                @endforeach
                            </select>
                            <div class="error" data-error="store_house_id"></div>
                        </div>

                        <!-- Brand -->
                        <div class="form-group">
                            <label for="brand_id">Brand</label>
                            <select name="brand_id" id="brand_id" class="form-control">
                                <option value="">--Select---</option>
                                @foreach ($get_brands as $data)
                                    <option value="{{ $data->id }}">{{ $data->name }}</option>
                                @endforeach
                            </select>
                            <div class="error" data-error="brand_id"></div>
                        </div>

                        <!-- Category -->
                        <div class="form-group">
                            <label for="prod_cat_id">Product Category</label>
                            <select name="prod_cat_id" id="prod_cat_id" class="form-control">
                                <option value="">--Select---</option>
                                @foreach ($get_prod_cat as $data)
                                    <option value="{{ $data->id }}">{{ $data->name }}</option>
                                @endforeach
                            </select>
                            <div class="error" data-error="prod_cat_id"></div>
                        </div>

                        <!-- Product Name -->
                        <div class="form-group">
                            <label for="prod_name">Product Name</label>
                            <input type="text" name="prod_name" id="prod_name" class="form-control">
                            <div class="error" data-error="prod_name"></div>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="5" class="form-control"></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" onclick="closeAddModal()" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
