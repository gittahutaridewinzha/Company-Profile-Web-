<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            margin-top: 90px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 850px;
            max-width: 90%;
        }
    </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>
    <div class="container">
        <h2 class="text-center mb-4">Sign Up</h2>

        <div class="mb-3">
            <label for="role" class="form-label">Register as:</label>
            <select id="role" class="form-select" onchange="toggleForm()">
                <option value="admin">Admin</option>
                <option value="designer">Designer</option>
            </select>
        </div>

        <!-- Form Pendaftaran Admin -->
        <form id="admin-form" method="POST" action="{{ route('register.admin') }}">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="no_telp" class="form-label">No Telepon</label>
                    <input type="text" name="no_telp" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>

        <!-- Form Pendaftaran Designer -->
        <form id="designer-form" method="POST" action="{{ route('register.designer') }}" style="display: none;">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="no_telp" class="form-label">No Telepon</label>
                    <input type="text" name="no_telp" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3">Sudah punya akun? <a href="#">Login</a></p>
    </div>

    <script>
        function toggleForm() {
            var role = document.getElementById("role").value;
            var adminForm = document.getElementById("admin-form");
            var designerForm = document.getElementById("designer-form");

            if (role === "admin") {
                adminForm.style.display = "block";
                designerForm.style.display = "none";
            } else {
                adminForm.style.display = "none";
                designerForm.style.display = "block";
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let errorMessage = "{{ session('error') }}";

            if (errorMessage.trim() !== "") {
                Swal.fire({
                    title: "Registrasi Gagal ❌",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "Coba Lagi"
                });
            }
        });
    </script>
</body>

</html>
