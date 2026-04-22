<div class="p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
    <table class="dataTableClass_no_print w-full text-sm text-left text-gray-500 dark:text-gray-400"
        style="width:100%">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th rowspan="2" style="text-align: center !important">NO</th>
                <th rowspan="2" style="width: 50px !important;">Nama Kegiatan</th>

                <th colspan="4"
                    style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431);">
                    Pemasukan
                </th>
                <th colspan="4"
                    style="text-align: center !important ;background-color:  rgba(255, 166, 0, 0.532);">
                    Pengeluaran
                </th>

                <th rowspan="2">Saldo Kas</th>
            </tr>
            <tr>

                <th style="background-color: rgba(121, 233, 121, 0.431);">Infaq</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">Tabungan</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">DPP</th>
                <th style="background-color:  rgba(121, 233, 121, 0.431);">MAHAD</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">Infaq</th>
                <th style="background-color: rgba(255, 166, 0, 0.532);">Tabungan</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">DPP</th>
                <th style="background-color:  rgba(255, 166, 0, 0.532);">MAHAD</th>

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
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b></td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
                </td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b></td>
                <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="text-align: center; "><b></b></td>
                <td style="font-size: smaller; "><b>{{ toRupiah($currentSaldo) }}</b></td>
            </tr>

            @foreach ($pemasukans as $pemasukan)
                {{-- Hitung total pemasukan bulan ini --}}

                @php
                    $pemasukanDPP = $pemasukan['totalDpp'];
                    $pemasukanTabungan = $pemasukan['totalTabungan'];
                    $pemasukanSPP = $pemasukan['totalSpp'];
                    $pemasukanMahad = $pemasukan['totalMahad'];
                    $totalPemasukan = $pemasukanDPP + $pemasukanTabungan + $pemasukanSPP + $pemasukanMahad;
                    $currentSaldo += $totalPemasukan;
                @endphp

                {{-- Row Saldo Bulan --}}
                <tr>
                    <td style="text-align: center"><b>-</b></td>
                    <td><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanDPP) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanTabungan) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanSPP) }}</b></td>
                    <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanMahad) }}</b></td>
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

                        $pengeluaranDPP =
                            $pengeluaran->jenis_id === $banks[0]->id ? $pengeluaran->jumlah : 0;
                        $pengeluaranTabungan =
                            $pengeluaran->jenis_id === $banks[1]->id ? $pengeluaran->jumlah : 0;
                        $pengeluaranSPP =
                            $pengeluaran->jenis_id === $banks[2]->id ? $pengeluaran->jumlah : 0;
                        $pengeluaranMahad = $totalPengeluaran;
                        $totalPengeluaran =
                            $pengeluaranDPP + $pengeluaranTabungan + $pengeluaranSPP + $pengeluaranMahad;
                        $currentSaldo -= $totalPengeluaran;
                    @endphp

                    <tr>
                        <td style="text-align: center">{{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                        <td style="font-size: smaller;">{{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}
                        </td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        <td style="text-align: center"></td>
                        {{-- Output Pengeluaran Per Jenis --}}
                        <td style="text-align: center; font-size: smaller;">
                            {{ toRupiah($pengeluaranDPP) }}
                        </td>
                        <td style="text-align: center; font-size: smaller;">
                            {{ toRupiah($pengeluaranTabungan) }}</td>
                        <td style="text-align: center; font-size: smaller;">
                            {{ toRupiah($pengeluaranSPP) }}
                        </td>

                        <td style="font-size: smaller; text-align:center">
                            {{ toRupiah($pengeluaranMahad) }}
                        </td>
                        <td style="font-size: smaller; text-align:center">{{ toRupiah($currentSaldo) }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>


    </table>
</div>