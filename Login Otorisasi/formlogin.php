<html>
    <head>
        <link rel="stylesheet" href="formlogin.css">
    </head>
    
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title text-black" id="successModalLabel">Pesan Pengiriman</h5>
            </div>
            <div class="modal-body">
            Anda sudah Register!
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
        </div>
    </div>

    <body>
        <form method="POST" action="otentikasilogin.php">
            <table>
                <tr><td>Username</td><td><input type="text" name="username" required=""></td></tr>
                <tr><td>Password</td><td><input type="password" name="password" required=""></td></tr>
                <tr><td colspan="2"><button type="submit" onclick="showModal()" name="btnkirim">Login</button></td></tr>
            </table>
        </form>
    </body>

    <script>
    function showModal() {
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
    }
  </script>

</html>
