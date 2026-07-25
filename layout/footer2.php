<!-- ================= SCRIPT JAVASCRIPT ================= -->

    <!-- 1. jQuery (WAJIB PALING ATAS!) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- 2. Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" 
            crossorigin="anonymous"></script>

    <!-- 3. DataTables Core JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- 4. DataTables Bootstrap 5 Integration JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- 5. Font Awesome 5 JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" 
            integrity="sha384-rOA1PnstxnOBLzAIMBG1OKNloP1BiHMQVhCPxrHI28128QVZA0Bm8q2F40deXic3" 
            crossorigin="anonymous"></script>

     <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

     <script>
    CKEDITOR.replace('alamat', {
        filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
        filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        height: '400px'
    });
</script>

     <script>
        CKEDITOR.replace('alamat');
     </script>
     
     
    <!-- 6. Inisialisasi DataTables -->
    <script>
        $(document).ready(function() {
            // Hanya jalankan DataTables jika di halaman tersebut ada elemen id="table"
            if ($('#table').length) {
                $('#table').DataTable();
            }
        });
    </script>

  </body>
</html>