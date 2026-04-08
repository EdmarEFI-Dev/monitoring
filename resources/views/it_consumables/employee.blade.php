<div class="card p-3 mb-5">
    <div class="row">
        <div class="p-1">
            <button onclick="loadEmployees('')" class="btn btn-primary">Active</button>
            <button onclick="loadEmployees('archived')" class="btn btn-secondary">Archived</button>
            <table id="myTable" class="display">
                <thead>
                    <tr>
                        <th>Employee No</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employee_list as $data)
                        <tr>
                            <td>{{ $data->emp_no }}</td>
                            <td>{{ $data->name }}</td>
                            <td>
                                @if ($type == '')
                                    <button onclick="editEmp('{{ $data->id }}'); sanitize('emp');"
                                        class="btn btn-warning"><i class="bi bi-pencil-square"></i></button>
                                    {{-- @endif --}}
                                    <button onclick="viewItem('{{ $data->id }}')" class="btn btn-success"><i
                                            class="bi bi-eye"></i></button>

                                    <button onclick="archivedEmp('{{ $data->id }}')" class="btn btn-danger"><i
                                            class="bi bi-archive"></i></button>
                                    {{-- @if ($user == 'admin') --}}
                                @else
                                    <button onclick="restoreEmp('{{ $data->id }}')" class="btn btn-danger"><i
                                            class="bi bi-archive"></i></button>
                                @endif


                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Add employee Modal & Upload file -->
<div class="modal fade" id="empModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><span id="modal_title"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div id="upload" style="display: none;">
                <form id="fileForm" action="{{ route('store_file') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <label for="file">Employee File Uploader('.csv')</label>
                        <input type="file" name="file" id="file" class="form-control mt-2" accept=".csv">
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal()" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>
                        <button type="submit" onclick="submitFunction('fileForm')" class="btn btn-primary">Save
                            changes</button>
                    </div>
                </form>
            </div>
            <div id="employee" style="display: none;">
                <form id="empForm" action="{{ route('store_employee') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="text" name="hide_id" id="hide_id"
                            value="{{ old('hide_id', session('fetch_product.id')) }}" class="hidden">
                        <div class="form-group">
                            <label for="emp_no">Employee No</label>
                            <input type="text" name="emp_no" id="emp_no" class="form-control">
                            <div class="error" data-error="emp_no"></div>
                        </div>
                        <div class="form-group">
                            <label for="emp_name">Employee Name</label>
                            <input type="text" name="emp_name" id="emp_name" class="form-control">
                            <div class="error" data-error="emp_name"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal()" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>
                        <button type="submit" onclick="submitFunction('empForm')" class="btn btn-primary">Save
                            changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Items Modal -->
<div class="modal fade" id="viewItemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">List of Items</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body">
                <div id="itemTableCont"></div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeItems()" class="btn btn-secondary"
                    data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
