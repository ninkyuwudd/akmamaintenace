<table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 border border-gray-300"
                    style="width:100%; border-collapse: collapse;">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>

                            <th rowspan="2"
                                style="width: 50px !important; border: 1px solid black; font-size: 10px;"><p style="color: black;">Nama Kegiatan</p>
                            </th>

                            <th colspan="6"
                                style="text-align: center !important; background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Pemasukan</p>
                            </th>
                            <th colspan="6"
                                style="text-align: center !important; background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Pengeluaran</p>
                            </th>

                            <th rowspan="2" style="border: 1px solid black; font-size: 10px;"><p style="color: black;">Saldo Kas</p></th>
                        </tr>
                        <tr>

                            <th
                                style="background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Dpp Mahad</p></th>
                            <th
                                style="background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Operasional</p></th>
                            <th
                                style="background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Konsumsi</p></th>
                            <th
                                style="background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Jas</p></th>
                            <th
                                style="background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Kesehatan</p></th>
                            <th
                                style="background-color: rgba(121, 233, 121, 0.431); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Kitab</p></th>

                            <th
                                style="background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Dpp Mahad</p></th>
                            <th
                                style="background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Operasional</p></th>
                            <th
                                style="background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Konsumsi</p></th>
                            <th
                                style="background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Jas</p></th>
                            <th
                                style="background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Kesehatan</p></th>
                            <th
                                style="background-color: rgba(255, 166, 0, 0.532); border: 1px solid black; font-size: 10px;">
                                <p style="color: black;">Kitab</p></th>

                        </tr>
                    </thead>
                    @php $currentSaldo = 0; @endphp

                    <tbody>
                        @php

                            $currentSaldo += $totalJumlahSaldoAwal;
                        @endphp
                        <tr>

                            <td style="border: 1px solid black; font-size: 10px;"><p style="color: black;"><b>Saldo Awal</b></p></td>
                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanDppMahad) }}</b></p></td>
                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanOperasional) }}</b></p></td>
                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanKonsumsi) }}</b></p></td>
                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanJas) }}</b></p></td>
                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanKesehatan) }}</b></p></td>
                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanKitab) }}</b></p></td>

                            <td style="border: 1px solid black; font-size: 10px; text-align: center;"><p style="color: black;"><b></b></p></td>
                            <td style="border: 1px solid black; font-size: 10px; text-align: center;"><p style="color: black;"><b></b></p></td>
                            <td style="border: 1px solid black; font-size: 10px; text-align: center;"><p style="color: black;"><b></b></p></td>
                            <td style="border: 1px solid black; font-size: 10px; text-align: center;"><p style="color: black;"><b></b></p></td>
                            <td style="border: 1px solid black; font-size: 10px; text-align: center;"><p style="color: black;"><b></b></p></td>
                            <td style="border: 1px solid black; font-size: 10px; text-align: center;"><p style="color: black;"><b></b></p></td>

                            <td style="border: 1px solid black; font-size: 10px;">
                                <p style="color: black;"><b>{{ toRupiah($currentSaldo) }}</b></p></td>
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

                                <td style="border: 1px solid black; font-size: 10px;">
                                    <p style="color: black;"><b>{{ $pemasukan['month_name'] }}</b></p></td>
                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($pemasukanDppMahad) }}</b></p></td>
                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($pemasukanOperasional) }}</b></p></td>
                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($pemasukanKonsumsi) }}</b></p></td>
                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($pemasukanJas) }}</b></p></td>
                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($pemasukanKesehatan) }}</b></p></td>
                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($pemasukanKitab) }}</b></p></td>

                                <td style="text-align: center; font-size: 10px; border: 1px solid black;"><p style="color: black;"><b></b></p></td>
                                <td style="text-align: center; font-size: 10px; border: 1px solid black;"><p style="color: black;"><b></b></p></td>
                                <td style="text-align: center; font-size: 10px; border: 1px solid black;"><p style="color: black;"><b></b></p></td>
                                <td style="text-align: center; font-size: 10px; border: 1px solid black;"><p style="color: black;"><b></b></p></td>
                                <td style="text-align: center; font-size: 10px; border: 1px solid black;"><p style="color: black;"><b></b></p></td>
                                <td style="text-align: center; font-size: 10px; border: 1px solid black;"><p style="color: black;"><b></b></p></td>

                                <td style="font-size: 10px; border: 1px solid black;">
                                    <p style="color: black;"><b>{{ toRupiah($currentSaldo) }}</b></p></td>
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
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;">
                                        <p style="color: black;">{{ $pengeluaran->created_at->format('d/m/Y') }}</p>
                                    </td>
                                    {{-- <td style="font-size: 10px;">
                                
                            </td> --}}
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;">
                                        <p style="color: black;">{{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</p></td>
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;"></td>
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;"></td>
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;"></td>
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;"></td>
                                    <td style="text-align: center; border: 1px solid black; font-size: 10px;"></td>
                                    {{-- Output Pengeluaran Per Jenis --}}
                                    <td style="text-align: center; font-size: 10px; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($pengeluaranDppMahad) }}</p>
                                    </td>
                                    <td style="text-align: center; font-size: 10px; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($pengeluaranOperasional) }}</p></td>
                                    <td style="text-align: center; font-size: 10px; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($pengeluaranKonsumsi) }}</p>
                                    </td>

                                    <td style="font-size: 10px; text-align:center; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($pengeluaranJas) }}</p>
                                    </td>
                                    <td style="font-size: 10px; text-align:center; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($pengeluaranKesehatan) }}</p>
                                    </td>
                                    <td style="font-size: 10px; text-align:center; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($pengeluaranKitab) }}</p>
                                    </td>
                                    <td style="font-size: 10px; text-align:center; border: 1px solid black;">
                                        <p style="color: black;">{{ toRupiah($currentSaldo) }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>