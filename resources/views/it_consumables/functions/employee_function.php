<script>
    // Data
    let hide_id = document.getElementById('hide_id');
    let emp_no = document.getElementById('emp_no');
    let emp_name = document.getElementById('emp_name');
    let modal_title = document.getElementById('modal_title');
    let itemTable = document.getElementById('itemTable');
    let employeeForm = document.getElementById('employee');
    let getFile = document.getElementById('upload');

    function sanitize(value) {
        console.log(value);
        if (value == 'emp') {
            hide_id.value = '';
            emp_no.value = '';
            emp_name.value = '';
            modal_title.innerText = 'Add Employee';
            employeeForm.style.display = 'block';
            getFile.style.display = 'none';
        } else {
            modal_title.innerText = 'Import File';
            employeeForm.style.display = 'none';
            getFile.style.display = 'block';
        }

        showModal();
    }

    function showModal() {
        $('#empModal').modal('show');
    }

    function closeModal() {
        $('#empModal').modal('hide');
    }

    function editEmp(value) {
        let url = "/get_emp/" + value;
        getData(url)
            .then(response => {
                hide_id.value = response.data.id;
                emp_no.value = response.data.emp_no;
                emp_name.value = response.data.name;
                modal_title.innerText = 'Edit Employee';
                showModal();
            })
    }

    function archivedEmp(value) {
        let url = "/archived_employee/" + value;
        getData(url)
            .then(response => {
                location.reload();
            })
    }

    function restoreEmp(value) {
        let url = "/restore_archived_employee/" + value;
        getData(url)
            .then(response => {
                location.reload();
            })
    }

    function viewItem(value) {
        let $url = '/view_items/' + value;
        getData($url)
            .then(response => {
                itemTableCont.innerHTML = response.data;
            })
        $('#viewItemModal').modal('show');
    }

    function loadEmployees(type) {
        window.location.href = `/consumables?type=${type}`;
    }

    function closeItems() {
        $('#viewItemModal').modal('hide');
    }

    // Get Url
    function getData(url) {
        return fetch(url)
            .then(res => res.json())
    }
</script>

<!-- submit -->
<script>
    function submitFunction(clickedForm) {

        document.querySelector('#' + clickedForm).addEventListener('submit', function(e) {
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

                            if (response.data == 'success') {
                                window.location.reload();
                            }

                            if (response.hasOwnProperty("errors")) {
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
                            if (response.hasOwnProperty('err')) {
                                Swal.fire({
                                    title: 'Invalid',
                                    text: response.err,
                                    icon: 'error',
                                    type: 'error'
                                })
                            }
                        });
                }
            });

        });
    }
</script>