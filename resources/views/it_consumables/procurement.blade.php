<div class="p-3">
    <table id="myTable" class="display">
     <div>
           <button class="btn btn-primary" onclick="loadProcurement('')">
        Active
    </button>

    <button class="btn btn-secondary" onclick="loadProcurement('archived')">
        Archived
    </button>
     </div>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Request Qty</th>
                <th>Date Request</th>
                <th>Units</th>
                <th>Total Price Received</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($request_list as $data)
                <tr>
                    <td>{{ $data->product->name }}</td>
                    <td>{{ $data->request_qty }}</td>
                    <td>{{ $data->date_request }}</td>
                    <td>{{ $data->unit }}</td>
                    <td>{{ number_format($data->total_price,2) }}</td>
                    <td>
             @if(request('type') == 'archived')
                     @if($data->is_received)
                            <button onclick="receivedRequest('{{ $data->id }}')" class="btn btn-warning"><i class="bi bi-receipt"></i></button>
                            
                            </button>
                 @endif
            <button class="btn btn-danger" data-toggle="modal" data-target="#archiveModal" onclick="restPro('{{ $data->id }}')">
                                            <i class="bi bi-archive"></i>
                                        </button>

    @else
    @if ($data->is_received)
    <button onclick="receivedRequest('{{ $data->id }}')" class="btn btn-warning">
            <i class="bi bi-receipt"></i>
        </button>
        
    @endif

        <button class="btn btn-danger" data-toggle="modal" data-target="#archiveModal" onclick="archPro('{{ $data->id }}')">
            <i class="bi bi-archive"></i>
        </button>
    @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<!-- Request Modal -->
<div class="modal fade" id="procureModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Procurement Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true"></span>
                </button>
            </div>
            <form id="consForm" action="{{ route('store_request') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" name="hide_id" id="hide_id" value="{{ old('hide_id', session('fetch_product.id')) }}" class="hidden">
                    <div class="form-group">
                        <label for="prod_cat_id">Product Category</label>
                        <select name="prod_cat_id" id="prod_cat_id" class="form-select" onchange="filterProd(); return false;" value="{{ old('prod_cat_id', session('fetch_product.product_cat_id')) }}">
                            <option value="0">--Select---</option>
                            @foreach ($get_prod_cat as $data)
                                <option value="{{ $data->id }}"
                                @if (session('fetch_product.product_cat_id') == $data->id || $check_cat == $data->id)
                                    selected
                                @endif
                                >{{ $data->name }}</option>
                            @endforeach
                        </select>
                        <div class="error" data-error="prod_cat_id"></div>
                    </div>
                    <div class="form-group">
                        <label for="brand_id">Brand</label>
                        <select name="brand_id" id="brand_id" class="form-select" onchange="filterProd(); return false;" value="{{ old('brand_id', session('fetch_product.brand_id')) }}">
                            <option value="0">--Select---</option>
                            @foreach ($get_brands as $data)
                                <option value="{{ $data->id }}"
                                @if (session('fetch_product.brand_id') == $data->id || $check_brand == $data->id)
                                    selected
                                @endif
                                >{{ $data->name }}</option>
                            @endforeach
                        </select>
                        <div class="error" data-error="brand_id"></div>
                    </div>
                    <div class="form-group">
                        <label for="product_id">Product</label>
                        <select name="product_id" id="product_id" onchange="selectProduct(); return false;" class="form-select" value="{{ old('product_id', session('fetch_product.product_id')) }}">
                            <option value="0">--Select---</option>
                            @foreach ($get_products as $data)
                                <option value="{{ $data->id }}"
                                @if (session('fetch_product.product_id') == $data->id )
                                    selected
                                @endif
                                >{{ $data->name }}</option>
                            @endforeach
                        </select>
                        <div class="error" data-error="product_id"></div>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" row="5" class="form-control" readonly>{{ old('description', session('fetch_product.description')) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="rq_qty">Request Qty</label>
                        <input type="number" name="rq_qty" id="rq_qty" onchange="if(this.value<0)this.value=0" class="form-control" value="{{ old('rq_qty', session('fetch_product.rq_qty')) }}">
                        <div class="error" data-error="rq_qty"></div>
                    </div>
                    <div class="form-group">
                        <label for="unit">Unit(Optional)</label>
                        <input type="text" name="unit" id="unit" class="form-control">
                        <label class="small text-muted">Example: pc, pcs, meter, box, set</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
            </div>
        </div>
    </div>
<!-- Received -->
 <div class="modal fade" id="receivedModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Received Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true"></span>
                </button>
            </div>
            <form id="receivedForm" action="{{ route('store_items') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" id="received_id" name="received_id" class="hidden" readonly >
                    </div>
                    <div class="form-group">
                        <label for="display_prod">Product</label>
                        <input type="text" name="display_prod" id="display_prod" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="total_price">Total Price</label>
                        <input type="number"  name="total_price" id="total_price" onchange="if(this.value<0)this.value=0" class="form-control">
                        <div class="error" data-error="total_price"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="receivedRequestClose()" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
            </div>
        </div>
    </div>