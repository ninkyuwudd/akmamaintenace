<table class="w-full text-sm text-left text-black border border-gray-300"
style="width:100%; border-collapse: collapse;">
<thead
    class="text-xs uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-300"
    style="color: black;">
    <tr>
        {{-- <th style="text-align: center !important; border: 1px solid gray;">NO</th> --}}
        <th style="border: 1px solid gray; color: black;">Nama Kegiatan</th>

        <th
            style="text-align: center !important ;background-color: rgba(121, 233, 121, 0.431); border: 1px solid gray; color: black;">
            Pemasukan
        </th>
        <th
            style="text-align: center !important ;background-color: rgba(255, 166, 0, 0.532); border: 1px solid gray; color: black;">
            Pengeluaran
        </th>

        <th style="text-align:center; border: 1px solid gray; color: black;">Saldo Kas</th>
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
        <td style="font-size: smaller; border: 1px solid black; color: black;"><b>Saldo Awal</b></td>
        @if ($selectedBank == 'DPP')
            <td style="font-size: smaller; border: 1px solid black; color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b>
            </td>
        @elseif($selectedBank == 'SPP')
            <td style="font-size: smaller; border: 1px solid black; color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b>
            </td>
        @elseif($selectedBank == 'Tabungan')
            <td style="font-size: smaller; border: 1px solid black; color: black;">
                <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
            </td>
        @elseif($selectedBank == 'MAHAD')
            <td style="font-size: smaller; border: 1px solid black; color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b>
            </td>
        @endif
        <td style="font-size: smaller; border: 1px solid black; color: black;"><b></b></td>
        @if ($selectedBank == 'DPP')
            <td style="font-size: smaller; border: 1px solid black; color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanDpp) }}</b>
            </td>
        @elseif($selectedBank == 'SPP')
            <td style="font-size: smaller; border: 1px solid black; color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanSpp) }}</b>
            </td>
        @elseif($selectedBank == 'Tabungan')
            <td style="font-size: smaller; border: 1px solid black; color: black;">
                <b>{{ toRupiah($totalSaldoAwalPemasukanTabungan) }}</b>
            </td>
        @elseif($selectedBank == 'MAHAD')
            <td style="font-size: smaller; border: 1px solid black; color: black;"><b>{{ toRupiah($totalSaldoAwalPemasukanMahad) }}</b>
            </td>
        @endif
        </td>
    </tr>
    @foreach ($pemasukans as $pemasukan)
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

        <tr>
            <td style="border: 1px solid gray; color: black;"><b>Saldo Bulan {{ $pemasukan['month_name'] }}</b>
            </td>
            <td style="text-align: center;border: 1px solid gray; color: black;">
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
                </b>
            </td>
            <td style="text-align: center; border: 1px solid gray; color: black;"><b></b></td>
            <td style="text-align: center; border: 1px solid gray; color: black;">
                <b>{{ toRupiah($currentSaldo) }}</b>
            </td>
        </tr>

        @php $counter = 1; @endphp
        @foreach ($pengeluaranPerBank as $pengeluaran)
            @if ($pengeluaran->month_name == $pemasukan['month_name'])
                @php
                    $currentSaldo -= $pengeluaran->jumlah;
                @endphp
                <tr>
                    <td style="border: 1px solid gray; color: black;">
                        {{ $pengeluaran->created_at->format('d/m/Y') }}</td>
                    <td
                        style="border: 1px solid gray; font-size: smaller; width: 50%; word-wrap: break-word; padding-left: 10px; padding-right: 10px; color: black;">
                        {{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
                    <td style="border: 1px solid gray; color: black;"></td>
                    <td style="text-align: center; border: 1px solid gray; color: black;">
                        <b>{{ toRupiah($pengeluaran->jumlah) }}</b>
                    </td>
                    <td style="text-align: center; border: 1px solid gray; color: black;">
                        {{ toRupiah($currentSaldo) }}</td>
                </tr>
            @endif
        @endforeach
    @endforeach
</tbody>
</table>
