<div class="mb-4 p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
    <table class="dataTableClass_simple w-full text-sm text-left text-gray-500 dark:text-gray-400"
        style="width:100%">

        <thead>
            <tr>
                <th style="padding: 10px;"></th>
       
                    @foreach ($banks as $bank)
                        @if ($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                            @continue
                        @endif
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
            
                    @foreach ($banks as $bank)
                        @if ($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                            @continue
                        @endif
                        @if ($bank->jenis == 'DPP')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b></td>
                        @elseif($bank->jenis == 'SPP')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b>
                            </td>
                        @elseif($bank->jenis == 'Tabungan')
                            <td style="font-size: smaller; ">
                                <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
                            </td>
                        @elseif($bank->jenis == 'MAHAD')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b>
                            </td>
                        @endif
                    @endforeach
       
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalJumlahSaldoAwal) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">PENERIMAAN</td>
            
                    @foreach ($banks as $bank)
                        @if ($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                            @continue
                        @endif
                        @if ($bank->jenis == 'DPP')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalJumlahPemasukanDpp) }}</b></td>
                        @elseif($bank->jenis == 'SPP')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalJumlahPemasukanSpp) }}</b></td>
                        @elseif($bank->jenis == 'Tabungan')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalJumlahPemasukanTabungan) }}</b>
                            </td>
                        @elseif($bank->jenis == 'MAHAD')
                            <td style="font-size: smaller; "><b>{{ toRupiah($totalJumlahPemasukanMahad) }}</b></td>
                        @endif
                    @endforeach
    
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalSemuaPemasukan) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">PENGELUARAN</td>
       
                    @foreach ($banks->reverse() as $key => $bank)
                        @if ($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                            @continue
                        @endif
                        @if (isset($totalJumlahPengeluaran[$banks->count() - $key]))
                            <td style="padding: 4px; font-size: smaller;"><b>
                                    {{ toRupiah($totalJumlahPengeluaran[$banks->count() - $key]) }}</b></td>
                        @else
                            <td style="padding: 4px; font-size: smaller;">-</td>
                        @endif
                    @endforeach

                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalSemuaPengeluaran) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">SALDO KAS</td>
              
                    @foreach ($banks as $key => $bank)
                        @if ($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                            @continue
                        @endif
                        <td style="font-size: smaller;">
                            <b>
                                {{ isset($totalJumlahPengeluaran[$bank->id])
                                    ? toRupiah(
                                        match ($bank->jenis) {
                                            'DPP' => $totalJumlahPemasukanDpp + $totalSaldoAwalPemasukanDpp - $totalJumlahPengeluaran[$bank->id],
                                            'SPP' => $totalJumlahPemasukanSpp + $totalSaldoAwalPemasukanSpp - $totalJumlahPengeluaran[$bank->id],
                                            'Tabungan' => $totalJumlahPemasukanTabungan +
                                                $totalSaldoAwalPemasukanTabungan -
                                                $totalJumlahPengeluaran[$bank->id],
                                            'MAHAD' => $totalJumlahPemasukanMahad + $totalSaldoAwalPemasukanMahad - $totalJumlahPengeluaran[$bank->id],
                                            default => 0,
                                        },
                                    )
                                    : toRupiah(
                                        match ($bank->jenis) {
                                            'DPP' => $totalJumlahPemasukanDpp,
                                            'SPP' => $totalJumlahPemasukanSpp,
                                            'Tabungan' => $totalJumlahPemasukanTabungan + $totalSaldoAwalPemasukanTabungan,
                                            'MAHAD' => $totalJumlahPemasukanMahad,
                                            default => 0,
                                        },
                                    ) }}
                            </b>
                        </td>
                    @endforeach
             
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</td>

            </tr>

        </tbody>
    </table>
</div>