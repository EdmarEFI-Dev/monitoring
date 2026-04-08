<!-- Modal Load -->
@if (session('fetch_product.id'))
    <script>
        $(function() {
            showModal();
        });
    </script>
@endif
<!-- Methods -->
<script>
    function closeModal() {
        $('#exampleModal').modal('hide');
    }

    function showModal() {
        errorClear();
        $('#exampleModal').modal('show');
    }

    function showModalAdd() {
        errorClear();
        $('#exampleModalAdd').modal('show');
    }

    function closeAddModal() {
        $('#exampleModalAdd').modal('hide');
    }


    function errorClear() {
        document.querySelectorAll(".error").forEach(el => el.innerText = "");
    }

    function filterStorage() {
        const val = document.getElementById('storage').value;
        window.location.href = "fiterStorage/" + val;
    }

    function filterBrand() {
        const val = document.getElementById('brand').value;
        window.location.href = "fiterBrand/" + val;
    }

    function filterProdCat() {
        const val = document.getElementById('product_cat').value;
        window.location.href = "filterProdCat/" + val;
    }
</script>
<!-- submit -->
<script>
    document.querySelector('#consForm').addEventListener('submit', function(e) {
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
                                const errorDiv = document.querySelector(
                                    `[data-error="${field}"]`);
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

<script>
    document.querySelector('#consFormAdd').addEventListener('submit', function(e) {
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
                                const errorDiv = document.querySelector(
                                    `[data-error="${field}"]`);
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
