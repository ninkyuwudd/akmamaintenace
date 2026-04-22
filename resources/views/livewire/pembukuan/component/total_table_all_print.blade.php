<div class="text-sm text-left text-gray-500 dark:text-gray-400" style="color: black;">
    <table style="font-family: 'Times New Roman', Times, serif; color: black;">
        <thead>
            <tr>
                <th style="padding: 4px; border: 1px solid black; color: black;"></th>
                @foreach ($banks as $bank)
                @if($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                @continue
            @endif
                    <th style="padding: 4px; border: 1px solid black; color: black;">
                        {{ $bank->jenis == 'SPP' ? 'INFAQ' : $bank->jenis }}
                    </th>
                @endforeach
                <th style="padding: 4x; border: 1px solid black; color: black;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">SALDO AWAL</td>
                @foreach ($banks as $bank)
                    @if($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                        @continue
                    @endif
                    @if ($bank->jenis == 'DPP')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalSaldoAwalPemasukanDpp) }}</td>
                    @elseif($bank->jenis == 'SPP')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalSaldoAwalPemasukanSpp) }}</td>
                    @elseif($bank->jenis == 'Tabungan')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</td>
                    @elseif($bank->jenis == 'MAHAD')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalSaldoAwalPemasukanMahad) }}</td>
                    @endif
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalJumlahSaldoAwal) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">PENERIMAAN</td>
                @foreach ($banks as $bank)
                @if($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                @continue
            @endif
                    @if ($bank->jenis == 'DPP')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalJumlahPemasukanDpp) }}</td>
                    @elseif($bank->jenis == 'SPP')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalJumlahPemasukanSpp) }}</td>
                    @elseif($bank->jenis == 'Tabungan')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalJumlahPemasukanTabungan) }}</td>
                    @elseif($bank->jenis == 'MAHAD')
                        <td style="font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalJumlahPemasukanMahad) }}</td>
                    @endif
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalSemuaPemasukan) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">PENGELUARAN</td>
                @foreach ($banks->reverse() as $key => $bank)
                @if($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                @continue
            @endif
                    @if (isset($totalJumlahPengeluaran[$banks->count() - $key]))
                        <td style="padding: 4px; font-size: smaller; border: 1px solid black; color: black;">
                            {{ toRupiah($totalJumlahPengeluaran[$banks->count() - $key]) }}</td>
                    @else
                        <td style="padding: 4px; font-size: smaller; border: 1px solid black; color: black;">-</td>
                    @endif
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalSemuaPengeluaran) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">SALDO KAS</td>
                @foreach ($banks as $key => $bank)
                @if($selectedBank == 'kas komite' && $bank->jenis == 'MAHAD')
                @continue
            @endif
                    <td style="font-size: smaller; border: 1px solid black; color: black;">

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

                    </td>
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</td>
            </tr>
        </tbody>
    </table>
</div>