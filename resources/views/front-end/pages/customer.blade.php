<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f9f9f9]">

<div class="min-h-screen flex items-center justify-center">
    <div class="flex w-full max-w-screen-xl shadow-lg rounded-lg overflow-hidden">

        <!-- Kiri: Gambar -->
        <div class="w-1/2 bg-cover bg-center relative hidden md:block" style="background-image: url('images/resource/customerpage.jpg');">
            <div class="absolute bottom-0 bg-black bg-opacity-50 text-white p-8 w-full">
                <h2 class="text-3xl font-bold mb-2">Tim Professional</h2>
                <p>Pengalaman kerjasama dengan tim berpengalaman yang telah menyelesaikan lebih dari 850 project interior.</p>
            </div>
        </div>

        <!-- Kanan: Form -->
        <div class="w-full md:w-1/2 bg-white px-8 py-12 flex flex-col justify-center">
            <div class="flex justify-center mb-6">
                <img src="{{asset('images/resource/logo.png')}}" alt="Logo" class="h-12 w-auto">
            </div>
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Kami akan menghubungi Anda.</h2>
            <form action="{{ route('customer.store') }}" method="POST">
                @csrf
                <!-- Nama & Sapaan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bagaimana kami harus memanggil Anda?</label>
                    <div class="flex gap-2">
                        <select name="panggilan" class="w-1/3 border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-green-200">
                            <option value="Ibu">Ibu</option>
                            <option value="Bapak">Bapak</option>
                        </select>
                        <input type="text" name="name" placeholder="Nama Lengkap" class="w-2/3 border border-gray-300 rounded px-3 py-2" required>
                    </div>
                </div>

                <!-- Nomor Telepon -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_telp" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>

                <!-- Tombol Daftar -->
                <button type="submit" class="w-full bg-[#D3D3D3] text-black py-2 rounded">
                    Daftar
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
