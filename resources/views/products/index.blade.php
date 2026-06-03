<x-app-layout>

    <div class="max-w-7xl mx-auto py-6 px-4">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold">
                Daftar Barang
            </h2>

            <a href="{{ route('products.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Tambah Barang
            </a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama Barang</th>
                        <th class="p-3">Merk</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                    <tr class="border-t">

                        <td class="p-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-3">
                            {{ $product->category->name }}
                        </td>

                        <td class="p-3">
                            {{ $product->code }}
                        </td>

                        <td class="p-3">
                            {{ $product->name }}
                        </td>

                        <td class="p-3">
                            {{ $product->brand }}
                        </td>

                        <td class="p-3">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </td>

                        <td class="p-3">
                            {{ $product->stock }}
                        </td>

                        <td class="p-3">
                            <div class="flex gap-2">

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('products.destroy', $product) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus barang ini?')"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">

                                        Hapus

                                    </button>

                                </form>

                            </div>
                        </td>



                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center p-4">
                            Belum ada data barang
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>