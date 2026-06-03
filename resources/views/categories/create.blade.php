<x-app-layout>
    <div class="max-w-4xl mx-auto py-6 px-4">

        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-2xl font-semibold mb-6">
                Tambah Kategori
            </h2>

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2 text-sm font-medium">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 text-sm font-medium">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"></textarea>
                </div>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </form>

        </div>

    </div>
</x-app-layout>