<html>
    <head>
        <!-- Make sure Bootstrap CSS and JS are linked in your <head> for the modal functionality -->
        <link rel="stylesheet" href="formlogin.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    
    <body>
        <!-- Modal Structure -->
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="submitForm()" name="btnkirim">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form id="loginForm" method="POST" action="otentikasilogin2.php">
            <table>
                <tr><td>Username</td><td><input type="text" name="username" required=""></td></tr>
                <tr><td>Password</td><td><input type="password" name="password" required=""></td></tr>
                <tr><td colspan="2"><button type="button" onclick="showModal()">Login</button></td></tr>
            </table>
        </form>

        <!-- JavaScript -->
        <script>
            // Function to show the modal
            function showModal() {
                var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                myModal.show();
            }

            // Function to submit the form after modal is closed
            function submitForm() {
                document.getElementById('loginForm').submit();
            }
        </script>
    </body>
</html>
