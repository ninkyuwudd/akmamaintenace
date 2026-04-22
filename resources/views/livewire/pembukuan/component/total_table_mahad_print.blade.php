<div class="text-sm text-left text-gray-500 dark:text-gray-400">
    <table style="font-family: 'Times New Roman', Times, serif;">
        <thead>
            <tr>
                <th style="padding: 4px; border: 1px solid black;"></th>
                @foreach ($mahadBank as $bank)
                    <th style="padding: 4px; border: 1px solid black;">
                        <p style="color: black;">{{ $bank->jenis == 'SPP' ? 'INFAQ' : $bank->jenis }}</p>
                    </th>
                @endforeach
                <th style="padding: 4x; border: 1px solid black;">
                    <p style="color: black;">Jumlah</p>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">SALDO AWAL</p>
                </td>
                @foreach ($mahadBank as $bank)
                    @if ($bank->jenis == 'Konsumsi')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalSaldoAwalPemasukanKonsumsi) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Operasional')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalSaldoAwalPemasukanOperasional) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Jas')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalSaldoAwalPemasukanJas) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Kesehatan')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalSaldoAwalPemasukanKesehatan) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Kitab')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalSaldoAwalPemasukanKitab) }}</p>
                        </td>
                    @elseif($bank->jenis == 'DPP Mahad')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalSaldoAwalPemasukanDppMahad) }}</p>
                        </td>
                    @endif
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">{{ toRupiah($totalJumlahSaldoAwal) }}</p>
                </td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">PENERIMAAN</p>
                </td>
                @foreach ($mahadBank as $bank)
                    @if ($bank->jenis == 'Konsumsi')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPemasukanKonsumsi) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Operasional')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPemasukanOperasional) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Jas')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPemasukanJas) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Kesehatan')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPemasukanKesehatan) }}</p>
                        </td>
                    @elseif($bank->jenis == 'Kitab')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPemasukanKitab) }}</p>
                        </td>
                    @elseif($bank->jenis == 'DPP Mahad')
                        <td style="font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPemasukanDppMahad) }}</p>
                        </td>
                    @endif
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">{{ toRupiah($totalSemuaPemasukan) }}</p>
                </td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">PENGELUARAN</p>
                </td>
                @foreach ($mahadBank as $key => $bank)
                    @if (isset($totalJumlahPengeluaran[$bank->id]))
                        <td style="padding: 4px; font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">{{ toRupiah($totalJumlahPengeluaran[$bank->id]) }}</p>
                        </td>
                    @else
                        <td style="padding: 4px; font-size: smaller; border: 1px solid black;">
                            <p style="color: black;">Rp 0</p>
                        </td>
                    @endif
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">{{ toRupiah($totalSemuaPengeluaran) }}</p>
                </td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">SALDO KAS</p>
                </td>
                @foreach ($mahadBank as $key => $bank)
                    <td style="font-size: smaller; border: 1px solid black;">
                        <p style="color: black;">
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
                        </p>
                    </td>
                @endforeach
                <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                    <p style="color: black;">{{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</p>
                </td>
            </tr>
        </tbody>
    </table>
</div>
