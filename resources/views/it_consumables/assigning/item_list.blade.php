@include('master')
<x-app-layout>
<div class="container">
    <div class="d-flex justify-content-start pt-5">
        <a href="{{ route('module.consumables.index') }}"><button class="btn btn-outline-danger"><i class="bi bi-box-arrow-left"></i>Back</button></a>
    </div>
    <div class="card mt-2">
        <div id="received" data-received='@json($data_list)'></div>
        <div class="card-body">
            <table id="myTable" >
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Asset Code</th>
                        <th>Serial No.</th>
                        <th>Assign To</th>
                        <th>Assigned By</th>
                        <th>Date Assigned</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data_list as $data)
                        <tr>
                            <td>{{ $data->product_name }}</td>
                            <td>{{ $data->product_status }}</td>
                            <td>{{ $data->asset_code }}</td>
                            <td>{{ $data->serial_no }}</td>
                            <td>{{ $data->assign_to }}</td>
                            <td>{{ $data->user_name }}</td>
                            <td>{{ $data->date_assigned }}</td>
                            <td>
                                <button onclick="showData('{{ $data->id }}', 'a')" class="btn btn-success"><i class="{{ $data->assign_to ? 'bi bi-person-check mr-2' : 'bi bi-person-plus' }}"></i></button>
                                @if($role == 'admin')
                                    <button class="btn btn-primary" onclick="showData('{{ $data->id }}', 'c')"><i class="bi bi-nintendo-switch"></i></button>
                                @endif
                                <button class="btn btn-warning" onclick="showHistory('{{ $data->id }}')"><i class="bi bi-clock-history"></i></button>
                            </td> 
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>
<!-- History -->
<div class="modal fade" id="hisModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Assigned History</h5>
                    <span aria-hidden="true"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="history"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeHis()" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<!-- Modal -->
    <div class="modal fade" id="itemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Item Details</h5>
                <span aria-hidden="true"></span>
                </button>
            </div>
            <form id="itemForm" action="{{ route('update_items') }}">
                @csrf
                <div class="modal-body">
                    <input type="text" name="hide_id" id="hide_id" class="hidden">
                    <input type="text" name="type_act" id="type_act" class="hidden">
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" name="product_name" id="product_name" class="form-control" readonly>
                    </div>
                    <div class="form-group" id="statCont">
                        <label for="">Status</label>
                        <input type="text" name="status" id="status" class="form-control" readonly>
                    </div>
                    <div class="form-group" id="stat_cont">
                        <label for="select_status">Select Status</label>
                        <select name="select_status" id="select_status" class="form-control">
                            <option value="">---Select Status---</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="asset_code">Asset Code</label>
                        <input type="text" name="asset_code" id="asset_code" class="form-control" >
                    </div>
                    <div class=form-group>
                        <label for="serial_no">Serial No</label>
                        <input type="text" name="serial_no" id="serial_no" class="form-control" >
                    </div>
                    <!-- <div class="form-group">
                        <label for="assign_to">Assign To</label>
                        <input type="text" name="assign_to" id="assign_to" class="form-control" >
                    </div> -->
                    <div class="form-group">
                        <label for="assign_to">Assign To</label>
                        <select name="assign_to" id="assign_to" class="form-control">
                            <option value="0">--Select Employee--</option>
                            @foreach ($employee as $data)
                                <option value="{{ $data->id }}">{{ $data->name }}{{ '(' }} {{ $data->emp_no }}{{ ')' }}</option>
                            @endforeach
                        </select>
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
<!-- Methods -->
<script>
    function showHistory(value){
    let history = document.getElementById('history');
    let url = "/assign_his/"+ value;
    getData(url)
    .then(response=>{
        history.innerHTML = response.data;
        $('#hisModal').modal('show');
    })
    }
    function closeHis(){
        $('#hisModal').modal('hide');
    }
    function showData(value, type){

        let sample = document.getElementById('sample');
        let hide = document.getElementById('hide_id');
        let assetCode = document.getElementById('asset_code');
        let serialNo = document.getElementById('serial_no');
        // let assignTo = document.getElementById('assign_to');
        let select = document.getElementById('select_status');
        let selectCont = document.getElementById('stat_cont');
        let action = document.getElementById('type_act');
        let url = "/get_item/"+ value;

        getData(url)
        .then(response => {
            
            if(type == 'c'){
                selectCont.style.display = 'block';
                statCont.style.display = 'none';
                assetCode.readOnly = true;
                serialNo.readOnly = true;
                // assignTo.readOnly = true;
            }
            else if(type == 'a'){
                statCont.style.display = 'block'
                selectCont.style.display = 'none';
                assetCode.readOnly = false;
                serialNo.readOnly = false;
                // assignTo.readOnly = false;
            }

            hide.value = response.data.id;
            assetCode.value = response.data.asset_code;
            serialNo.value = response.data.serial_no;
            // assignTo.value = response.data.assign_to;
            select.value = response.data.product_status_id;
            action.value = type;

            receivedItem(value);
        })
        .catch(error => {
            console.error('Fetch error:', error);
        });
    }
    function showModal(){
        $('#itemModal').modal('show');
    }
    function closeModal(){
        $('#itemModal').modal('hide');
    }
    // Get Url
    function getData(url){
        return fetch(url)
        .then(res => res.json())
    }
    // convert to json
    function receivedItem(value){
        
        const items = JSON.parse(
             document.getElementById('received').dataset.received
        );
        items.forEach(item =>{
            if(item.id == value){
               document.getElementById('product_name').value = item.product_name;
               document.getElementById('status').value = item.product_status;
            }
        })
        showModal();
    }
</script>

@include('footer')

<!-- submit -->
<script>

document.querySelector('#itemForm').addEventListener('submit', function(e) {
    e.preventDefault();
        Swal.fire({
            title: 'Confirm',
            text: "Are you sure to save this record ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then((result) => {
        if (result.isConfirmed) {
        let formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(response => {
            if(response.data == 'success'){
                window.location.reload();
            }
        });
        }
    });
});

</script>

<!-- Data table -->
@include('dataTable.data_table')