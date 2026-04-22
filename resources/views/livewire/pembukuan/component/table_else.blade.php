<div class="p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
    <table class="dataTableClass_no_print w-full text-sm text-left text-gray-500 dark:text-gray-400"
        style="width:100%">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th style="text-align: center !important">NO</th>
                <th>Nama Kegiatan</th>

                <th style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431);">
                    Pemasukan
                </th>
                <th style="text-align: center !important ;background-color:  rgba(255, 166, 0, 0.532);">
                    Pengeluaran
                </th>

                <th>Saldo Kas</th>
            </tr>

        </thead>

        @php $currentSaldo = 0; @endphp
        <tbody>
            @php

                if ($selectedBank == 'DPP') {
                    $totalPemasukan = $totalSaldoAwalPemasukanDpp;
                } elseif ($selectedBank == 'SPP') {
                    $totalPemasukan = $totalSaldoAwalPemasukanSpp;
                } elseif ($selectedBank == 'Tabungan') {
                    $totalPemasukan = $totalSaldoAwalPemasukanTabungan;
                } elseif ($selectedBank == 'MAHAD') {
                    $totalPemasukan = $totalSaldoAwalPemasukanMahad;
                } else {
                    $totalPemasukan = $pemasukanDPP + $pemasukanTabungan + $pemasukanSPP + $pemasukanMahad;
                }
                $currentSaldo += $totalPemasukan;
            @endphp
            <tr>
                <td style="text-align: center"><b>-</b></td>
                <td><b>Saldo Awal</b></td>



                {{-- <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanSPP) }}</b></td> --}}
                @if ($selectedBank == 'DPP')
                    <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b>
                    </td>
                @elseif($selectedBank == 'SPP')
                    <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b>
                    </td>
                @elseif($selectedBank == 'Tabungan')
                    <td style="font-size: smaller; ">
                        <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
                    </td>
                @elseif($selectedBank == 'MAHAD')
                    <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b>
                    </td>
                @endif
                {{-- <td style="text-align:center; font-size: smaller;">

            <b>{{ toRupiah($pemasukan->total * ($banks->where('jenis', $selectedBank)->first()->presentase / 100)) }}</b>
        </td> --}}
                <td style="font-size: smaller;"><b></b></td>
                {{-- <td style="font-size: smaller;"><b>{{ toRupiah($totalJumlahSaldoAwal) }}</b> --}}
                @if ($selectedBank == 'DPP')
                    <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b>
                    </td>
                @elseif($selectedBank == 'SPP')
                    <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b>
                    </td>
                @elseif($selectedBank == 'Tabungan')
                    <td style="font-size: smaller; ">
                        <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
                    </td>
                @elseif($selectedBank == 'MAHAD')
                    <td style="font-size: smaller; "><b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b>
                    </td>
                @endif
                </td>
            </tr>
            @foreach ($pemasukans as $pemasukan)
                {{-- Hitung total pemasukan bulan ini --}}
                @php
                    $pemasukanDPP = $pemasukan['totalDpp'];
                    $pemasukanTabungan = $pemasukan['totalTabungan'];
                    $pemasukanSPP = $pemasukan['totalSpp'];
                    $pemasukanMahad = $pemasukan['totalMahad'];
                    if ($selectedBank == 'DPP') {
                        $totalPemasukan = $pemasukanDPP;
                    } elseif ($selectedBank == 'SPP') {
                        $totalPemasukan = $pemasukanSPP;
                    } elseif ($selectedBank == 'Tabungan') {
                        $totalPemasukan = $pemasukanTabungan;
                    } elseif ($selectedBank == 'MAHAD') {
                        $totalPemasukan = $pemasukanMahad;
                    } else {
                        $totalPemasukan =
                            $pemasukanDPP + $pemasukanTabungan + $pemasukanSPP + $pemasukanMahad;
                    }
                    $currentSaldo += $totalPemasukan;
                @endphp
                {{-- Row Saldo Bulan --}}
                <tr>
                    <td style="text-align: center"><b>-</b></td>
                    <td><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b></td>



                    {{-- <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanSPP) }}</b></td> --}}
                    @if ($selectedBank == 'DPP')
                        <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanDPP) }}</b></td>
                    @elseif($selectedBank == 'SPP')
                        <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanSPP) }}</b></td>
                    @elseif($selectedBank == 'Tabungan')
                        <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanTabungan) }}</b></td>
                    @elseif($selectedBank == 'MAHAD')
                        <td style="font-size: smaller; "><b>{{ toRupiah($pemasukanMahad) }}</b></td>
                    @endif
                    {{-- <td style="text-align:center; font-size: smaller;">

                <b>{{ toRupiah($pemasukan->total * ($banks->where('jenis', $selectedBank)->first()->presentase / 100)) }}</b>
            </td> --}}
                    <td style="font-size: smaller;"><b></b></td>
                    <td style="font-size: smaller;"><b>{{ toRupiah($currentSaldo) }}</b>
                    </td>
                </tr>

                {{-- Pengeluaran Bulan --}}
                @php $counter = 1; @endphp
                @foreach ($pengeluaranPerBank as $pengeluaran)
                    @if ($pengeluaran->month_name == $pemasukan['month_name'])
                        @php
                            $currentSaldo -= $pengeluaran->jumlah;
                        @endphp
                        <tr>
                            <td>{{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                            <td>{{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
                            <td></td>
                            <td style="font-size: smaller;">{{ toRupiah($pengeluaran->jumlah) }}</td>
                            <td style="font-size: smaller;">{{ toRupiah($currentSaldo) }}</td>
                        </tr>
                    @endif
                @endforeach
            @endforeach

        </tbody>


    </table>
</div>