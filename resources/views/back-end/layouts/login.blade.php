<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        <h2 class="text-center mb-4">Login</h2>

        <div class="mb-3">
            <label for="role" class="form-label">Login as:</label>
            <select id="role" class="form-select" onchange="toggleForm()">
                <option value="admin">Admin</option>
                <option value="designer">Designer</option>
            </select>
        </div>

        <!-- Form Login Admin -->
        <form id="admin-form" method="POST" action="{{ route('login.admin') }}">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <!-- Form Login Designer -->
        <form id="designer-form" method="POST" action="{{ route('login.designer') }}" style="display: none;">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <p class="text-center mt-3">Belum punya akun? <a href="#">Register</a></p>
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
                    title: "Login Gagal ❌",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "Coba Lagi"
                });
            }
        });
    </script>
</body>

</html>
