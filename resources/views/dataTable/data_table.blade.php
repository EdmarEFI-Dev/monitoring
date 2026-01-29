<script>
  $(document).ready(function () {
    $('#myTable').DataTable({
        pageLength: 10,
        paging: true,
        searching: true,
        ordering: false,
        info: true,
        lengthChange: false,
        order: [[0, 'desc']],
    });
  });
</script>