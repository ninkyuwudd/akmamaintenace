<div>
    <h1 class="text-xl font-bold">History Pemasukan Mahad</h1>

    <div class="p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md overflow-auto mt-4">
        <table class="dataTableClass w-full text-sm text-left text-gray-500 dark:text-gray-400" style="width:100%">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="text-center">No</th>
               
         
                    <th class="text-center">Operasional</th>
                    <th class="text-center">Konsumsi</th>
                    <th class="text-center">Jas</th>
                    <th class="text-center">Kesehatan</th>
                    <th class="text-center">Kitab</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Bulan</th>
                    <th class="text-center">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allPemasukan as $index => $pemasukan)
                    @if($pemasukan->kategori == 'mahad')
                    <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-center" style="text-align: left !important;">{{ toRupiah($pemasukan->operasional) }}</td>
                        <td class="text-center" style="text-align: left !important;">
                            {{ toRupiah($pemasukan->konsumsi) }}
                        </td>
                        <td class="text-center" style="text-align: left !important;">{{ toRupiah($pemasukan->jas) }}</td>
                        <td class="text-center" style="text-align: left !important;">{{ toRupiah($pemasukan->kesehatan) }}</td>
                        <td class="text-center" style="text-align: left !important;">{{ toRupiah($pemasukan->kitab) }}</td>
                        <td class="text-center" style="text-align: left !important;">{{ \Carbon\Carbon::parse($pemasukan->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="text-center" style="text-align: left !important;">{{\Carbon\Carbon::parse($pemasukan->pembayaran_bulan)->translatedFormat('M Y')  }}</td>
                        <td class="text-center" style="text-align: left !important;">{{ toRupiah($pemasukan->operasional + $pemasukan->konsumsi + $pemasukan->jas + $pemasukan->kesehatan + $pemasukan->kitab) }}</td>
                    </tr>

                    @endif
                @endforeach
            </tbody>
            <tfoot class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 font-bold">
                <tr>
                    <td class="text-center">Total</td>
                    <td class="text-center" >{{ toRupiah($allPemasukan->where('kategori', 'mahad')->sum('operasional')) }}</td>
                    <td class="text-center">{{ toRupiah($allPemasukan->where('kategori', 'mahad')->sum('konsumsi')) }}</td>
                    <td class="text-center">{{ toRupiah($allPemasukan->where('kategori', 'mahad')->sum('jas')) }}</td>
                    <td class="text-center">{{ toRupiah($allPemasukan->where('kategori', 'mahad')->sum('kesehatan')) }}</td>
                    <td class="text-center">{{ toRupiah($allPemasukan->where('kategori', 'mahad')->sum('kitab')) }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    <td class="text-center">{{ toRupiah($allPemasukan->where('kategori', 'mahad')->sum(function($item) { return $item->operasional + $item->konsumsi + $item->jas + $item->kesehatan + $item->kitab; })) }}</td>
                </tr>
            </tfoot>
        </table>
</div>