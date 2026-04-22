<div class="mb-4 p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
    <table class="dataTableClass_simple w-full text-sm text-left text-gray-500 dark:text-gray-400"
        style="width:100%">

        <thead>
            <tr>
                <th style="padding: 10px;"></th>
             
                    @foreach ($mahadBank as $bank)
                  
                        <th style="padding: 10px;">
                            {{ $bank->jenis == 'SPP' ? 'INFAQ' : $bank->jenis }}
                        </th>
                    @endforeach
             
                <th style="padding: 10px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 4px; font-weight: bold;">SALDO AWAL</td>
             
                    @foreach ($mahadBank as $bank)
                
                    @if ($bank->jenis == 'Konsumsi')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalSaldoAwalPemasukanKonsumsi) }}</td>
                @elseif($bank->jenis == 'Operasional')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalSaldoAwalPemasukanOperasional) }}</td>
                @elseif($bank->jenis == 'Jas')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalSaldoAwalPemasukanJas) }}</td>
                @elseif($bank->jenis == 'Kesehatan')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalSaldoAwalPemasukanKesehatan) }}</td>
                @elseif($bank->jenis == 'Kitab')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalSaldoAwalPemasukanKitab) }}</td>
                @elseif($bank->jenis == 'DPP Mahad')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalSaldoAwalPemasukanDppMahad) }}</td>
                @endif
                    @endforeach
      
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalJumlahSaldoAwal) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">PENERIMAAN</td>
             
                    @foreach ($mahadBank as $bank)
                    @if ($bank->jenis == 'Konsumsi')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalJumlahPemasukanKonsumsi) }}</td>
                @elseif($bank->jenis == 'Operasional')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalJumlahPemasukanOperasional) }}</td>
                @elseif($bank->jenis == 'Jas')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalJumlahPemasukanJas) }}</td>
                @elseif($bank->jenis == 'Kesehatan')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalJumlahPemasukanKesehatan) }}</td>
                @elseif($bank->jenis == 'Kitab')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalJumlahPemasukanKitab) }}</td>
                @elseif($bank->jenis == 'DPP Mahad')
                    <td style="font-size: smaller; ">
                        {{ toRupiah($totalJumlahPemasukanDppMahad) }}</td>
                @endif
                    @endforeach
         
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalSemuaPemasukan) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">PENGELUARAN</td>
             
                   @foreach ($mahadBank as $key => $bank)
                    @if (isset($totalJumlahPengeluaran[$bank->id]))
                        <td style="padding: 4px; font-size: smaller;">
                            {{ toRupiah($totalJumlahPengeluaran[$bank->id]) }}</td>
                        
                    @else
                        <td style="padding: 4px; font-size: smaller;">Rp 0</td>
                    @endif
                @endforeach

             
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalSemuaPengeluaran) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">SALDO KAS</td>
             
                @foreach ($mahadBank as $key => $bank)
                <td style="font-size: smaller;">

                    {{ isset($totalJumlahPengeluaran[$bank->id])
                        ? toRupiah(
                            match ($bank->jenis) {
                                'Dpp Mahad' => $totalJumlahPemasukanDppMahad + $totalSaldoAwalPemasukanDppMahad - $totalJumlahPengeluaran[$bank->id],
                                'Operasional' => $totalJumlahPemasukanOperasional + $totalSaldoAwalPemasukanOperasional - $totalJumlahPengeluaran[$bank->id],
                                'Konsumsi' => $totalJumlahPemasukanKonsumsi +
                                    $totalSaldoAwalPemasukanKonsumsi -
                                    $totalJumlahPengeluaran[$bank->id],
                                'Jas' => $totalJumlahPemasukanJas + $totalSaldoAwalPemasukanJas - $totalJumlahPengeluaran[$bank->id],
                                'Kesehatan' => $totalJumlahPemasukanKesehatan + $totalSaldoAwalPemasukanKesehatan - $totalJumlahPengeluaran[$bank->id],
                                'Kitab' => $totalJumlahPemasukanKitab + $totalSaldoAwalPemasukanKitab - $totalJumlahPengeluaran[$bank->id],
                                default => 0,
                            },
                        )
                        : toRupiah(
                            match ($bank->jenis) {
                                'Dpp Mahad' => $totalJumlahPemasukanDpp,
                                'Operasional' => $totalJumlahPemasukanOperasional,
                                'Konsumsi' => $totalJumlahPemasukanKonsumsi,
                                'Jas' => $totalJumlahPemasukanJas,
                                'Kesehatan' => $totalJumlahPemasukanKesehatan,
                                'Kitab' => $totalJumlahPemasukanKitab,
                                default => 0,
                            },
                        ) }}

                </td>
            @endforeach
            
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</td>

            </tr>

        </tbody>
    </table>
</div>