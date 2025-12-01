<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Update Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="nama_produk" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                            Nama Produk
                        </label>
                        <input type="text" name="nama_produk" id="nama_produk"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Masukkan nama produk" required>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                            Kategori
                        </label>
                        <select name="kategori" id="kategori"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-primary-500 focus:border-primary-500" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Pakaian">Pakaian</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stok" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                            Stok
                        </label>
                        <input type="number" name="stok" id="stok"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Jumlah stok tersedia" min="0" required>
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label for="gambar" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                            Upload Gambar
                        </label>
                        <input type="file" name="gambar" id="gambar" accept=".jpg, .jpeg, .png, .gif, .svg"
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-100 focus:outline-none">
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Format: JPG, PNG, GIF, max 2MB.</p>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end">
                        <a href="{{ route('product.index') }}" 
                           class="mr-3 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-100 dark:hover:bg-gray-500">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-800">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
