@props(['pemasukans','bankName','selectedMonth', 'selectedYear','pengeluaranPerBank', 'banks', 'selectedYear', 'selectedMonth', 'selectedBank', 'bankName', 'totalSaldoAwalPemasukanDpp', 'totalSaldoAwalPemasukanSpp', 'totalSaldoAwalPemasukanTabungan', 'totalSaldoAwalPemasukanMahad', 'totalJumlahSaldoAwal', 'totalJumlahPemasukanDpp', 'totalJumlahPemasukanSpp', 'totalJumlahPemasukanTabungan', 'totalJumlahPemasukanMahad',])



<div>
    <div style="font-family: 'Times New Roman', Times, serif;">
        <div class="flex justify-between items-center py-4 px-9 mx-5">
            <img src="{{ asset('images/logo_warna.png') }}" alt="logo man" class="w-25 h-25">
            <div class="justify-center items-center text-align-center text-center mr-9 pr-9">
                <h1 class="text-xl font-bold">KOMITE MADRASAH ALIYAH NEGERI TLOGO</h1>
                <h1 class="text-xl font-bold">KECAMATAN KANIGORO KABUPATEN BLITAR</h1>
                <h1>Jl. Raya Gaprang PO BOX 113 No. 32 Kanigoro Blitar</h1>
                <h1>No. Telp (0332)804047</h1>
            </div>
        </div>
        <div class="h-2 bg-gray-900 mb-4">
            <hr>
        </div>
        <div class="text-center mb-4">
            @if ($bankName == 'all' || $bankName == 'semua bank')
                <h1 class="font-bold">BUKU KAS UMUM</h1>
            @else
                <h1 class="font-bold">BUKU KAS {{ strtoupper($bankName) }}</h1>
            @endif

            <h1 class="font-bold">KOMITE MAN 1 KABUPATEN BLITAR TAHUN AJARAN
                {{ $selectedYear - 1 }}/{{ $selectedYear }}</h1>

            @if ($selectedMonth != 'semua bulan')
                @php
                    $monthsIndonesian = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ];
                @endphp
                <h1 class="font-bold">BULAN {{ strtoupper($monthsIndonesian[$selectedMonth]) }}
                    {{ $selectedYear }}</h1>
            @endif

        </div>



        @if ($selectedBank == null || $selectedBank == 'semua bank')
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 border border-gray-300"
                style="width:100%; border-collapse: collapse;">
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-gray-300">
                    <tr>
                        <th rowspan="2" style="text-align: center !important; border: 1px solid gray;">NO</th>
                        <th rowspan="2" style="border: 1px solid gray;">Nama Kegiatan</th>

                        <th colspan="4"
                            style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray;">
                            Pemasukan
                        </th>
                        <th colspan="4"
                            style="text-align: center !important ;background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray;">
                            Pengeluaran
                        </th>

                        <th rowspan="2" style="text-align:center;border: 1px solid gray;">Saldo Kas</th>
                    </tr>
                    <tr>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            Infaq</th>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            Tabungan</th>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            DPP</th>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            Mahad</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            Infaq</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            Tabungan</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            DPP</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            Mahad</th>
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
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b></td>
                        <td style="text-align: center; border: 1px solid gray "><b></b></td>
                        <td style="text-align: center; border: 1px solid gray"><b></b></td>
                        <td style="text-align: center; border: 1px solid gray"><b></b></td>
                        <td style="text-align: center;border: 1px solid gray "><b></b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($currentSaldo) }}</b></td>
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
                        <tr style="border: 1px solid black;">
                            <td style="text-align: center; border: 1px solid black;"><b>-</b></td>
                            <td style="border: 1px solid black;"><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b>
                            </td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanDPP) }}</b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanTabungan) }}</b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanSPP) }}</b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanMahad) }}</b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($currentSaldo) }}</b></td>
                        </tr>

                        {{-- Pengeluaran Bulan --}}
                        @php $counter = 1; @endphp
                        @foreach ($pengeluaranPerBank->where('month_name', $pemasukan['month_name']) as $pengeluaran)
                            @php
                                $pengeluaranDPP =
                                    $pengeluaran->jenis_id === $banks[0]->id ? $pengeluaran->jumlah : 0;
                                $pengeluaranTabungan =
                                    $pengeluaran->jenis_id === $banks[1]->id ? $pengeluaran->jumlah : 0;
                                $pengeluaranSPP =
                                    $pengeluaran->jenis_id === $banks[2]->id ? $pengeluaran->jumlah : 0;
                                $pengeluaranMahad =
                                    $pengeluaran->jenis_id === $banks[3]->id ? $pengeluaran->jumlah : 0;
                                $totalPengeluaran = $pengeluaranDPP + $pengeluaranTabungan + $pengeluaranSPP;
                                $currentSaldo -= $totalPengeluaran;
                            @endphp

                            <tr style="border: 1px solid black;">
                                <td style="text-align: center; border: 1px solid black;">
                                    {{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                                <td style="font-size: smaller; border: 1px solid black;">
                                    {{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                {{-- Output Pengeluaran Per Jenis --}}
                                <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranDPP) }}</td>
                                <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranTabungan) }}</td>
                                <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranSPP) }}</td>
                                <td style="font-size: smaller; text-align:center; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranMahad) }}</td>
                                <td style="font-size: smaller; text-align:center; border: 1px solid black;">
                                    {{ toRupiah($currentSaldo) }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @elseif ($selectedBank == 'kas komite')
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 border border-gray-300"
                style="width:100%; border-collapse: collapse;">
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-gray-300">
                    <tr>
                        <th rowspan="2" style="text-align: center !important; border: 1px solid gray;">NO</th>
                        <th rowspan="2" style="border: 1px solid gray;">Nama Kegiatan</th>

                        <th colspan="4"
                            style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray;">
                            Pemasukan
                        </th>
                        <th colspan="4"
                            style="text-align: center !important ;background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray;">
                            Pengeluaran
                        </th>

                        <th rowspan="2" style="text-align:center;border: 1px solid gray;">Saldo Kas</th>
                    </tr>
                    <tr>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            Infaq</th>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            Tabungan</th>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            DPP</th>
                        <th
                            style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                            Mahad</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            Infaq</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            Tabungan</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            DPP</th>
                        <th
                            style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                            Mahad</th>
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
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b></td>
                        <td style="text-align: center; border: 1px solid gray "><b></b></td>
                        <td style="text-align: center; border: 1px solid gray"><b></b></td>
                        <td style="text-align: center; border: 1px solid gray"><b></b></td>
                        <td style="text-align: center;border: 1px solid gray "><b></b></td>
                        <td style="font-size: smaller; border: 1px solid gray ">
                            <b>{{ toRupiah($currentSaldo) }}</b></td>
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
                        <tr style="border: 1px solid black;">
                            <td style="text-align: center; border: 1px solid black;"><b>-</b></td>
                            <td style="border: 1px solid black;"><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b>
                            </td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanDPP) }}</b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanTabungan) }}</b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanSPP) }}</b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($pemasukanMahad) }}</b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="text-align: center; border: 1px solid black;"><b></b></td>
                            <td style="font-size: smaller; border: 1px solid black;">
                                <b>{{ toRupiah($currentSaldo) }}</b></td>
                        </tr>

                        {{-- Pengeluaran Bulan --}}
                        @php $counter = 1; @endphp
                        @foreach ($pengeluaranPerBank->where('month_name', $pemasukan['month_name']) as $pengeluaran)
                            @php
                                $pengeluaranDPP =
                                    $pengeluaran->jenis_id === $banks[0]->id ? $pengeluaran->jumlah : 0;
                                $pengeluaranTabungan =
                                    $pengeluaran->jenis_id === $banks[1]->id ? $pengeluaran->jumlah : 0;
                                $pengeluaranSPP =
                                    $pengeluaran->jenis_id === $banks[2]->id ? $pengeluaran->jumlah : 0;
                                $pengeluaranMahad =
                                    $pengeluaran->jenis_id === $banks[3]->id ? $pengeluaran->jumlah : 0;
                                $totalPengeluaran = $pengeluaranDPP + $pengeluaranTabungan + $pengeluaranSPP;
                                $currentSaldo -= $totalPengeluaran;
                            @endphp

                            <tr style="border: 1px solid black;">
                                <td style="text-align: center; border: 1px solid black;">
                                    {{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                                <td style="font-size: smaller; border: 1px solid black;">
                                    {{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                <td style="text-align: center; border: 1px solid black;"></td>
                                {{-- Output Pengeluaran Per Jenis --}}
                                <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranDPP) }}</td>
                                <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranTabungan) }}</td>
                                <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranSPP) }}</td>
                                <td style="font-size: smaller; text-align:center; border: 1px solid black;">
                                    {{ toRupiah($pengeluaranMahad) }}</td>
                                <td style="font-size: smaller; text-align:center; border: 1px solid black;">
                                    {{ toRupiah($currentSaldo) }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @else
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 border border-gray-300"
                style="width:100%; border-collapse: collapse;">
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-gray-300">
                    <tr>
                        <th style="text-align: center !important; border: 1px solid gray;">NO</th>
                        <th style="border: 1px solid gray;">Nama Kegiatan</th>

                        <th
                            style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray;">
                            Pemasukan
                        </th>
                        <th
                            style="text-align: center !important ;background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray;">
                            Pengeluaran
                        </th>

                        <th style="text-align:center; border: 1px solid gray;">Saldo Kas</th>
                    </tr>
                </thead>

                @php $currentSaldo = 0; @endphp
                <tbody>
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
                            <td style="text-align: center; border: 1px solid gray;"><b>-</b></td>
                            <td style="border: 1px solid gray;"><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b>
                            </td>
                            <td style="text-align: center;border: 1px solid gray;">
                                <b>
                                    @if ($selectedBank == 'DPP')
                                        {{ toRupiah($pemasukanDPP) }}
                                    @elseif($selectedBank == 'SPP')
                                        {{ toRupiah($pemasukanSPP) }}
                                    @elseif($selectedBank == 'Tabungan')
                                        {{ toRupiah($pemasukanTabungan) }}
                                    @elseif($selectedBank == 'MAHAD')
                                        {{ toRupiah($pemasukanMahad) }}
                                    @endif
                                    {{-- {{ toRupiah($pemasukan->total * ($banks->where('jenis', $selectedBank)->first()->presentase / 100)) }} --}}

                                </b>
                            </td>
                            <td style="text-align: center; border: 1px solid gray;"><b></b></td>
                            <td style="text-align: center; border: 1px solid gray;">
                                <b>{{ toRupiah($currentSaldo) }}</b>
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
                                    <td style="border: 1px solid gray;">
                                        {{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                                    <td
                                        style="border: 1px solid gray; font-size: smaller; width: 50%; word-wrap: break-word; padding-left: 10px; padding-right: 10px;">
                                        {{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
                                    <td style="border: 1px solid gray;"></td>
                                    <td style="text-align: center; border: 1px solid gray;">
                                        <b>{{ toRupiah($pengeluaran->jumlah) }}</b>
                                    </td>
                                    <td style="text-align: center; border: 1px solid gray;">
                                        {{ toRupiah($currentSaldo) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <h1 style="font-family: 'Times New Roman', Times, serif;" class="text-left my-2 ">Pada hari ini ..........
        Buku Kas {{ $bankName == 'all' || $bankName == 'semua bank' ? 'Umum' : strtoupper($bankName) }} MAN 1
        Blitar
        Tahun Ajaran 2024/2025 </h1>
    <h1 style="font-family: 'Times New Roman', Times, serif;" class="text-left mb-2">ditutup dalam keadaan sebagai
        berikut.</h1>



    <div class="text-sm text-left text-gray-500 dark:text-gray-400">
        <table style="font-family: 'Times New Roman', Times, serif;">
            <thead>
                <tr>
                    <th style="padding: 4px; border: 1px solid black;"></th>
                    @foreach ($banks as $bank)
                        <th style="padding: 4px; border: 1px solid black;">
                            {{ $bank->jenis == 'SPP' ? 'INFAQ' : $bank->jenis }}
                        </th>
                    @endforeach
                    <th style="padding: 4x; border: 1px solid black;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">SALDO AWAL</td>
                    @foreach ($banks as $bank)
                        @if ($bank->jenis == 'DPP')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalSaldoAwalPemasukanDpp) }}</td>
                        @elseif($bank->jenis == 'SPP')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalSaldoAwalPemasukanSpp) }}</td>
                        @elseif($bank->jenis == 'Tabungan')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</td>
                        @elseif($bank->jenis == 'MAHAD')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalSaldoAwalPemasukanMahad) }}</td>
                        @endif
                    @endforeach
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                        {{ toRupiah($totalJumlahSaldoAwal) }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">PENERIMAAN</td>
                    @foreach ($banks as $bank)
                        @if ($bank->jenis == 'DPP')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalJumlahPemasukanDpp) }}</td>
                        @elseif($bank->jenis == 'SPP')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalJumlahPemasukanSpp) }}</td>
                        @elseif($bank->jenis == 'Tabungan')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalJumlahPemasukanTabungan) }}</td>
                        @elseif($bank->jenis == 'MAHAD')
                            <td style="font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalJumlahPemasukanMahad) }}</td>
                        @endif
                    @endforeach
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                        {{ toRupiah($totalSemuaPemasukan) }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">PENGELUARAN</td>
                    @foreach ($banks->reverse() as $key => $bank)
                        @if (isset($totalJumlahPengeluaran[$banks->count() - $key]))
                            <td style="padding: 4px; font-size: smaller; border: 1px solid black;">
                                {{ toRupiah($totalJumlahPengeluaran[$banks->count() - $key]) }}</td>
                        @else
                            <td style="padding: 4px; font-size: smaller; border: 1px solid black;">-</td>
                        @endif
                    @endforeach
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                        {{ toRupiah($totalSemuaPengeluaran) }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">SALDO KAS</td>
                    @foreach ($banks as $key => $bank)
                        <td style="font-size: smaller; border: 1px solid black;">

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
                    <td style="padding: 4px; font-weight: bold; border: 1px solid black;">
                        {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="font-family: 'Times New Roman', Times, serif;"
        class="flex justify-between items-center mt-3 px-8 py-3">
        <div class="text-center">
            <h1 class="">MENGETAHUI,</h1>
            <h1 class="  mb-8">KETUA</h1>
            <div class="py-7"></div>

            <h1 class="">H. IMRON ROSADY</h1>
        </div>
        <div class="text-center">
            <h1 class="">BLITAR, _______________</h1>
            <h1 class="  mb-8">BENDAHARA</h1>
            <div class="py-7"></div>

            <h1 class="">PRAPTI MAHMUDAH</h1>
        </div>
    </div>
</div>
