<x-app-layout>

<div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">


    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-5">

        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                Laporan Inventaris
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Rekap barang masuk, keluar, dan stok akhir
            </p>
        </div>


        <div class="flex gap-2">


            <a href="{{ route('reports.excel') }}"
                class="btn btn-sm bg-green-600 hover:bg-green-700 text-white border-none">

                Export Excel

            </a>


        </div>

    </div>




    {{-- TABLE --}}

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">


        <div class="overflow-x-auto">


            <table class="table table-sm w-full">


                <thead class="bg-gray-50 dark:bg-gray-900/50">

                    <tr>

                        <th class="text-xs uppercase">
                            Kode
                        </th>

                        <th class="text-xs uppercase">
                            Produk
                        </th>

                        <th class="text-xs uppercase text-center">
                            Masuk
                        </th>

                        <th class="text-xs uppercase text-center">
                            Keluar
                        </th>

                        <th class="text-xs uppercase text-center">
                            Stok Akhir
                        </th>

                        <th class="text-xs uppercase text-center">
                            Status
                        </th>

                    </tr>

                </thead>



                <tbody>


                @forelse($reports as $r)


                    @php

                        $stock = $r->total_in - $r->total_out;

                    @endphp



                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">


                        <td class="font-mono text-sm">
                            {{ $r->code }}
                        </td>


                        <td class="font-medium">
                            {{ $r->name }}
                        </td>



                        <td class="text-center text-green-600 font-semibold">

                            +{{ $r->total_in }}

                        </td>



                        <td class="text-center text-red-600 font-semibold">

                            -{{ $r->total_out }}

                        </td>




                        <td class="text-center">

                            <span class="font-bold text-blue-600">

                                {{ $stock }}

                            </span>

                        </td>




                        <td class="text-center">


                            @if($stock <= $r->minimum_stock)


                                <span
                                class="badge badge-error badge-sm">

                                    Low Stock

                                </span>


                            @else


                                <span
                                class="badge badge-success badge-sm">

                                    Safe

                                </span>


                            @endif


                        </td>



                    </tr>



                @empty


                    <tr>

                        <td colspan="6"
                        class="text-center py-10 text-gray-400">


                            Belum ada data laporan


                        </td>

                    </tr>


                @endforelse


                </tbody>


            </table>



        </div>


    </div>


</div>


</x-app-layout>