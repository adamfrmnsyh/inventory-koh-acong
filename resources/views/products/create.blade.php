<x-app-layout>
    <div class="max-w-4xl mx-auto py-6 px-4">

        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-2xl font-semibold mb-6">
                Tambah Barang
            </h2>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label>Kategori</label>

                    <select
                        name="category_id"
                        class="w-full border rounded-lg px-3 py-2">

                        <option value="">
                            Pilih Kategori
                        </option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-4">
                    <label>Kode Barang</label>

                    <input
                        type="text"
                        name="code"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Nama Barang</label>

                    <input
                        type="text"
                        name="name"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Merk</label>

                    <input
                        type="text"
                        name="brand"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Harga</label>

                    <input
                        type="number"
                        name="price"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Minimum Stok</label>

                    <input
                        type="number"
                        name="minimum_stock"
                        value="10"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Simpan
                </button>

            </form>

        </div>

    </div>
</x-app-layout>