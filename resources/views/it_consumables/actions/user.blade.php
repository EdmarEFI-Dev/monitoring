<div class="d-flex justify-content-end">
    <button class="btn btn-primary" onclick="sanitize()">Create User</button>
</div>
<div class="card mt-3">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_gather as $data)
                    <tr>
                        <td>{{ $data->id }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ strtoupper($data->role) }}</td>
                        <td><button class="btn btn-warning" onclick="edit('{{ $data->id }}')">Edit</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>