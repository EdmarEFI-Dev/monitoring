@include('master')
<x-app-layout>
    <div class="container">
        <div class="mt-5 mb-3">
            <a href="{{ route('module.consumables.index') }}" class="btn btn-outline-danger"><i class="bi bi-box-arrow-left"></i> Back</a>
        </div>
        <div class="card">
            <div class="card-body pt-5">
                <div class="row">
                    <div class="col-3">
                        <!-- side bar -->
                        <div>
                            <div class="d-flex justify-content-center">
                                <img src="{{ asset('images/esquire_new_logo.png') }}" alt="logo" width="100">
                            </div>
                            <ul class="action_tab">
                                <li class="{{ $tab_selected == 1 ? 'btn-active':'btn-deactive' }}">
                                    <a href="{{ route('selected_tab', 1) }}" id="storageTypeCont" style="width: 100%;"><i class="bi bi-back mr-2"></i>Storage Types</a>
                                </li>
                                <li class="{{ $tab_selected == 2 ? 'btn-active':'btn-deactive' }}">
                                    <a href="{{ route('selected_tab', 2) }}" id="showStorages" style="width: 100%;"><i class="bi bi-floppy-fill mr-2"></i>Storages</a>
                                </li>
                                <li class="{{ $tab_selected == 3 ? 'btn-active':'btn-deactive' }}">
                                    <a href="{{ route('selected_tab', 3) }}" id="showBrand" style="width: 100%;"><i class="bi bi-list-ul mr-2"></i>Brands</a>
                                </li>
                                <li class="{{ $tab_selected == 4 ? 'btn-active':'btn-deactive' }}">
                                    <a href="{{ route('selected_tab', 4) }}" id="showProdStat" style="width: 100%;"><i class="bi bi-bar-chart-fill mr-2"></i>Product Statuses</a>
                                </li>
                                <li class="{{ $tab_selected == 5 ? 'btn-active':'btn-deactive' }}">
                                    <a href="{{ route('selected_tab', 5) }}" id="showProdCat" style="width: 100%;"><i class="bi bi-bookmarks-fill mr-2"></i>Product Categories</a>
                                </li>
                                <li class="{{ $tab_selected == 6 ? 'btn-active':'btn-deactive' }}">
                                    <a href="{{ route('selected_tab', 6) }}" id="showProdCat" style="width: 100%;"><i class="bi bi-person-fill-gear mr-2"></i>User Settings</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-9">
                        <div class="d-flex justify-content-center front-header">
                            <p class="front-header mt-3">ESQUIRE FINANCING INC.</p>
                        </div>
                        <div class="d-flex justify-content-start nav-cont">
                            @if ($tab_selected == 1)
                                <p class="nav-header"> Storage Types</p>
                            @elseif($tab_selected == 2)
                                <p class="nav-header">Storages</p>
                            @elseif($tab_selected == 3)
                                <p class="nav-header">Brands</p>
                            @elseif($tab_selected == 4)
                                <p class="nav-header">Product Statuses</p>
                            @elseif($tab_selected == 5)
                                <p class="nav-header">Product Categories</p>
                            @elseif($tab_selected == 6)
                                <p class="nav-header">User Settings</p>
                            @endif
                            
                        </div>
                        <!-- content -->
                        <div class="card">
                            <div class="card-body">
                                @if($tab_selected == 1)
                                    <div id="storageTypeCont">
                                        @include('it_consumables.actions.storage_type')
                                    </div>
                                @elseif($tab_selected == 2)
                                    <div id="storageCont">
                                        @include('it_consumables.actions.storage')
                                    </div>
                                @elseif($tab_selected == 3)
                                    <div id="brandCont">
                                        @include('it_consumables.actions.brand')
                                    </div>
                                @elseif($tab_selected == 4)
                                    <div id="prodStatCont">
                                        @include('it_consumables.actions.product_status')
                                    </div>
                                @elseif($tab_selected == 5)
                                    <div id="prodCatCont">
                                        @include('it_consumables.actions.product_category')
                                    </div>
                                @elseif($tab_selected == 6)
                                    <div id="prodCatCont">
                                        @include('it_consumables.actions.user')
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('footer')
</x-app-layout>
<!-- Add employee Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel" ><span id="modal_title"></span></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"></span>
            </button>
        </div>
        <form id="userForm" action="{{ route('store_user') }}" method="POST">
            @csrf
            <div class="modal-body">
                <input type="text" name="hide_id" id="hide_id" value="{{ old('hide_id', session('user.id')) }}" class="hidden">
                <div class="form-group">
                    <label for="name">Username</label>
                    <input type="text" name="name" id="name" class="form-control">
                    <div class="error" data-error="name"></div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" class="form-control">
                    <div class="error" data-error="email"></div>
                </div>
                <div class="form-group pt-1">
                    <input type="checkbox" name="role" id="role" style="margin-right: 10px;"><label for="role">Admin</label>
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
<script>
    let hide_id = document.getElementById('hide_id');
    let name = document.getElementById('name');
    let email = document.getElementById('email');
    let role = document.getElementById('role');
    let title = document.getElementById('modal_title');
    let count = document.getElementById('count');
    let counting = 0;

    function edit(value){
        title.innerHTML = 'Edit User';
        let url = `/user_edit/${value}`;
        getData(url)
        .then(response => {
            hide_id.value = response.data.id;
            name.value = response.data.name;
            email.value = response.data.email;
            role.checked = response.data.role == 'admin' ? true :false;

            showModal();
        })
    }
    function sanitize(){
        title.innerHTML = 'Create User';
        hide_id.value = '';
        name.value = '';
        email.value = '';
        role.checked = false;

        showModal();
    }
    function showModal(){
        $('#userModal').modal('show');
    }
    function closeModal(){
        $('#userModal').modal('hide');
    }

    // Get Url
    function getData(url){
        return fetch(url)
        .then(res => res.json())
    }
</script>
<!-- submit -->
<script>
document.querySelector('#userForm').addEventListener('submit', function(e) {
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

            if(response.hasOwnProperty("errors")){
                const getError = response.errors;

                document.querySelectorAll(".error").forEach(el => el.innerText = "");

                Object.keys(getError).forEach(field => {
                    const errorDiv = document.querySelector(`[data-error="${field}"]`);
                    if (errorDiv) {
                        errorDiv.innerText = getError[field][0];
                    }
                });
                return;
            }
        });
    }
  });

});
</script>