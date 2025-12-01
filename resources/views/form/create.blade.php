<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <title>Document</title>
</head>
<body>
    <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg mb-80">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white text-center">
        Form Peminjaman Barang
    </h2>

    <form action="{{ route('form.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        {{-- Nama Peminjam --}}
        <div class="mb-4">
            <label for="nama_peminjam" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Peminjam
            </label>
            <input type="text" name="nama_peminjam" id="nama_peminjam"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                       focus:ring-blue-500 focus:border-blue-500 sm:text-sm">

        </div>

        {{-- Nama Barang --}}
        <div class="mb-4">
            <label for="nama_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Barang
            </label>
            <input type="text" name="nama_produk" id="nama_produk"
                value="{{ old('nama_produk') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                       focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
        </div>
        
        {{-- Tanggal Pinjam --}}
        <div class="mb-4">
            <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Tanggal Pinjam
            </label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                       focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
           
        </div>

        {{-- Tanggal Kembali --}}
        <div class="mb-6">
            <label for="tanggal_kembali" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Tanggal Kembali
            </label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                       focus:ring-blue-500 focus:border-blue-500 sm:text-sm">

        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-2">
            <a href="#"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
    

