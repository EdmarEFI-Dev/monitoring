<!-- Modal Load -->
@if((int) $check_cat > 0 && (int) $check_brand > 0 )
    <script>
        $(function (){
            showModal();
        });
    </script>
@endif

 <script>

    function sanitize(){
        let url = '/sanitize'
        getData(url)
        .then(response=>{
            if(response.data == 'success'){
                showModal();
            }
        })
    }

    function showModal(){
        $('#procureModal').modal('show');
    }
    function closeModal(){
        $('#procureModal').modal('hide');
    }
    function filterProd(){
        const cat =  document.getElementById('prod_cat_id').value;
        const brand =  document.getElementById('brand_id').value;
        
        if(cat !='0', brand!='0'){
            window.location.href="filter_dt_cat/" + cat +'/'+brand;
             
        }

    }
    function selectProduct(){
        const products = JSON.parse(
             document.getElementById('app').dataset.products
        );
        const val = document.getElementById('product_id').value;
        let desc = document.getElementById('description');
       products.forEach(item =>{
            if(item.id  == val){
                desc.value = item.description;
                return;
            }
        })
    }
    function receivedRequest(value){
        document.getElementById('received_id').value = value;
        
        const products = JSON.parse(
             document.getElementById('request').dataset.request
        );
        products.forEach(item =>{
            if(item.id == value){
                document.getElementById('display_prod').value = item.product.name;
            }
        })
        $('#receivedModal').modal('show');
    }
    function receivedRequestClose(){
        $('#receivedModal').modal('hide');
    }

    function archPro(value){
        let url = '/destroy_procurement/' + value;
        getData(url)
        .then(response =>{
            location.reload();
        })

    }

    function restPro(value){
        let url = '/restore_procurement/' + value;
        getData(url)
        .then(response =>{
            location.reload();
        })
    }

    // Get Url
    function getData(url){
        return fetch(url)
        .then(res => res.json())
    }
    function loadProcurement(type){
        window.location.href = `/consumables?type=${type}`;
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

<!-- received -->
 <script>

document.querySelector('#receivedForm').addEventListener('submit', function(e) {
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