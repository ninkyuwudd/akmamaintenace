<table class="w-full text-sm text-left border border-gray-300"
    style="width:100%; border-collapse: collapse; color: black;">
    <thead
        class="text-xs uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-300"
        style="color: black;">
        <tr>
            <th rowspan="2" style="text-align: center !important; border: 1px solid gray;">NO</th>
            <th rowspan="2" style="border: 1px solid gray;">Nama Kegiatan</th>

            @if ($selectedBank == 'kas komite')
                <th colspan="3"
                    style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray;">
                    Pemasukan
                </th>
                <th colspan="3"
                    style="text-align: center !important ;background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray;">
                    Pengeluaran
                </th>
            @else
                <th colspan="4"
                    style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray;">
                    Pemasukan
                </th>
                <th colspan="4"
                    style="text-align: center !important ;background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray;">
                    Pengeluaran
                </th>
            @endif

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
            @if ($selectedBank == '')
                <th
                    style="text-align:center; background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; font-size: smaller;">
                    Mahad</th>
            @endif
            <th
                style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                Infaq</th>
            <th
                style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                Tabungan</th>
            <th
                style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                DPP</th>
            @if ($selectedBank == '')
                <th
                    style="text-align:center; background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; font-size: smaller;">
                    Mahad</th>
            @endif
        </tr>
    </thead>
    @php $currentSaldo = 0; @endphp

    <tbody style="color: black;">
        @php
            $currentSaldo += $totalJumlahSaldoAwal;
        @endphp
        <tr>
            <td style="text-align: center"><b>-</b></td>
            <td><b>Saldo Awal</b></td>
            <td style="font-size: smaller; border: 1px solid gray ">
                <b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b>
            </td>
            <td style="font-size: smaller; border: 1px solid gray ">
                <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
            </td>
            <td style="font-size: smaller; border: 1px solid gray ">
                <b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b>
            </td>
            @if ($selectedBank == '')
                <td style="font-size: smaller; border: 1px solid gray ">
                    <b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b>
                </td>
            @endif
            <td style="text-align: center; border: 1px solid gray "><b></b></td>
            <td style="text-align: center; border: 1px solid gray"><b></b></td>
            <td style="text-align: center; border: 1px solid gray"><b></b></td>
            @if ($selectedBank == '')
                <td style="text-align: center;border: 1px solid gray "><b></b></td>
            @endif
            <td style="font-size: smaller; border: 1px solid gray ">
                <b>{{ toRupiah($currentSaldo) }}</b>
            </td>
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
                <td style="border: 1px solid black;"><b>Saldo Bulan
                        {{ $pemasukan['month_name'] }}</b>
                </td>
                <td style="font-size: smaller; border: 1px solid black;">
                    <b>{{ toRupiah($pemasukanDPP) }}</b>
                </td>
                <td style="font-size: smaller; border: 1px solid black;">
                    <b>{{ toRupiah($pemasukanTabungan) }}</b>
                </td>
                <td style="font-size: smaller; border: 1px solid black;">
                    <b>{{ toRupiah($pemasukanSPP) }}</b>
                </td>
                @if ($selectedBank == '')
                    <td style="font-size: smaller; border: 1px solid black;">
                        <b>{{ toRupiah($pemasukanMahad) }}</b>
                    </td>
                @endif
                <td style="text-align: center; border: 1px solid black;"><b></b></td>
                <td style="text-align: center; border: 1px solid black;"><b></b></td>
                <td style="text-align: center; border: 1px solid black;"><b></b></td>
                @if ($selectedBank == '')
                    <td style="text-align: center; border: 1px solid black;"><b></b></td>
                @endif
                <td style="font-size: smaller; border: 1px solid black;">
                    <b>{{ toRupiah($currentSaldo) }}</b>
                </td>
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
                @if ($totalPengeluaran == 0)
                    @continue
                @endif

                <tr style="border: 1px solid black;">
                    <td style="text-align: center; border: 1px solid black;">
                        {{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                    <td style="font-size: smaller; border: 1px solid black;">
                        {{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
                    <td style="text-align: center; border: 1px solid black;"></td>
                    <td style="text-align: center; border: 1px solid black;"></td>
                    <td style="text-align: center; border: 1px solid black;"></td>
                    @if ($selectedBank == '')
                        <td style="text-align: center; border: 1px solid black;"></td>
                    @endif
                    {{-- Output Pengeluaran Per Jenis --}}
                    <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                        {{ toRupiah($pengeluaranDPP) }}</td>
                    <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                        {{ toRupiah($pengeluaranTabungan) }}</td>
                    <td style="text-align: center; font-size: smaller; border: 1px solid black;">
                        {{ toRupiah($pengeluaranSPP) }}</td>
                    @if ($selectedBank == '')
                        <td style="font-size: smaller; text-align:center; border: 1px solid black;">
                            {{ toRupiah($pengeluaranMahad) }}</td>
                    @endif
                    <td style="font-size: smaller; text-align:center; border: 1px solid black;">
                        {{ toRupiah($currentSaldo) }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
