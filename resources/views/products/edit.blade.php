<x-app-layout>
    <div class="max-w-4xl mx-auto py-6 px-4">

        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-2xl font-semibold mb-6">
                Tambah Barang
            </h2>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label>Kategori</label>

                    <select
                        name="category_id"
                        class="w-full border rounded-lg px-3 py-2">

                        @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>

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
                        value="{{ $product->code }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Nama Barang</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ $product->name }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Merk</label>

                    <input
                        type="text"
                        name="brand"
                        value="{{ $product->brand }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Harga</label>

                    <input
                        type="number"
                        name="price"
                        value="{{ $product->price }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="mb-4">
                    <label>Minimum Stok</label>

                    <input
                        type="number"
                        name="minimum_stock"
                        value="{{ $product->minimum_stock }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <button
                    type="submit"
                    class="bg-yellow-600 text-white px-4 py-2 rounded-lg">
                    Simpan
                </button>

            </form>

        </div>

    </div>
</x-app-layout>