<div style="width:130%" class="p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
    <table class="dataTableClass_no_print text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th rowspan="2" style="text-align: center !important">NO</th>
                <th rowspan="2" style="width: 50px !important;">Nama Kegiatan</th>

                <th colspan="6"
                    style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431);">
                    Pemasukan
                </th>
                <th colspan="6"
                    style="text-align: center !important ;background-color:  rgba(255, 166, 0, 0.532);">
                    Pengeluaran
                </th>

                <th rowspan="2">Saldo Kas</th>
            </tr>
            <tr>

                <th style="background-color: rgba(121, 233, 121, 0.431);">Dpp Mahad</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">Operasional</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">Konsumsi</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">Jas</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">Kesehatan</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">Kitab</th>

                <th style="background-color:  rgba(255, 166, 0, 0.532);">Dpp Mahad</th>
                <th style="background-color: rgba(255, 166, 0, 0.532);">Operasional</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">Konsumsi</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">Jas</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">Kesehatan</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">Kitab</th>

            </tr>
        </thead>
        @php $currentSaldo = 0; @endphp

        <tbody>
            @php

                $currentSaldo += $totalJumlahSaldoAwal;
            @endphp
            <tr>
                <td style="text-align: center"><b>-</b></td>
                <td><b>Saldo Awal</b></td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanDppMahad) }}</b>
                </td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanOperasional) }}</b>
                </td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanKonsumsi) }}</b></td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanJas) }}</b></td>
                <td style="font-size: smaller; ">
                    <b>{{ toRupiah($totalSaldoAwalPemasukanKesehatan) }}</b>
                </td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanKitab) }}</b>
                </td>

                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>

                <td style="font-size: smaller; "><b>{{ toRupiah($currentSaldo) }}</b></td>
            </tr>

            @foreach ($pemasukans as $pemasukan)
                {{-- Hitung total pemasukan bulan ini --}}

                @php
                    $pemasukanKonsumsi = $pemasukan['totalKonsumsi'] ?? 0;
                    $pemasukanTabungan = $pemasukan['totalTabungan'] ?? 0;
                    $pemasukanOperasional = $pemasukan['totalOperasional'] ?? 0;
                    $pemasukanDppMahad = $pemasukan['totalDppMahad'] ?? 0;
                    $pemasukanJas = $pemasukan['totalJas'] ?? 0;
                    $pemasukanKesehatan = $pemasukan['totalKesehatan'] ?? 0;
                    $pemasukanKitab = $pemasukan['totalKitab'] ?? 0;
                    $totalPemasukan =
                        $pemasukanKonsumsi +
                        $pemasukanTabungan +
                        $pemasukanOperasional +
                        $pemasukanDppMahad +
                        $pemasukanJas +
                        $pemasukanKesehatan +
                        $pemasukanKitab;
                    $currentSaldo += $totalPemasukan;
                @endphp

                {{-- Row Saldo Bulan --}}
                <tr>
                    <td style="text-align: center"><b>-</b></td>
                    <td><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanDppMahad) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanOperasional) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanKonsumsi) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanJas) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanKesehatan) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanKitab) }}</b></td>

                    <td style="text-align: center; "><b></b></td>
                    <td style="text-align: center; "><b></b></td>
                    <td style="text-align: center; "><b></b></td>
                    <td style="text-align: center; "><b></b></td>
                    <td style="text-align: center; "><b></b></td>
                    <td style="text-align: center; "><b></b></td>

                    <td style="font-size: smaller; "><b>{{ toRupiah($currentSaldo) }}</b></td>
                </tr>

                {{-- Pengeluaran Bulan --}}


                @php $counter = 1; @endphp
                @foreach ($pengeluaranPerBank->where('month_name', $pemasukan['month_name']) as $pengeluaran)
                    @php
                        $pengeluaranDppMahad =
                            $pengeluaran->jenis_id === $mahadBank[0]->id ? $pengeluaran->jumlah : 0;
                        $pengeluaranOperasional =
                            $pengeluaran->jenis_id === $mahadBank[1]->id ? $pengeluaran->jumlah : 0;
                        $pengeluaranKonsumsi =
                            $pengeluaran->jenis_id === $mahadBank[2]->id ? $pengeluaran->jumlah : 0;
                        $pengeluaranJas =
                            $pengeluaran->jenis_id === $mahadBank[3]->id ? $pengeluaran->jumlah : 0;

                        $pengeluaranKesehatan =
                            $pengeluaran->jenis_id === $mahadBank[4]->id ? $pengeluaran->jumlah : 0;

                        $pengeluaranKitab =
                            $pengeluaran->jenis_id === $mahadBank[5]->id ? $pengeluaran->jumlah : 0;

                        $totalPengeluaran =
                            $pengeluaranJas +
                            $pengeluaranOperasional +
                            $pengeluaranKesehatan +
                            $pengeluaranKonsumsi +
                            $pengeluaranKitab +
                            $pengeluaranDppMahad;
                        $currentSaldo -= $totalPengeluaran;
                    @endphp

                    <tr>
                        <td style="text-align: center">{{ $pengeluaran->created_at->format('d/m/Y') }}
                        </td>
                        <td style="font-size: smaller;">
                            {{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}
                        </td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        {{-- Output Pengeluaran Per Jenis --}}
                        <td style="text-align: center; font-size: smaller;">
                            {{ toRupiah($pengeluaranDppMahad) }}
                        </td>
                        <td style="text-align: center; font-size: smaller;">
                            {{ toRupiah($pengeluaranOperasional) }}</td>
                        <td style="text-align: center; font-size: smaller;">
                            {{ toRupiah($pengeluaranKonsumsi) }}
                        </td>

                        <td style="font-size: smaller; text-align:center">
                            {{ toRupiah($pengeluaranJas) }}
                        </td>
                        <td style="font-size: smaller; text-align:center">{{ toRupiah($pengeluaranKesehatan) }}
                        </td>
                        <td style="font-size: smaller; text-align:center">
                            {{ toRupiah($pengeluaranKitab) }}
                        </td>
                        <td style="font-size: smaller; text-align:center">{{ toRupiah($currentSaldo) }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>


    </table>
</div>