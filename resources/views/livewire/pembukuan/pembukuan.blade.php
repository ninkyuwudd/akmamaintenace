<div>
    {{-- The best athlete wants his opponent at his best. --}}
    <div class="sm:flex sm:justify-between sm:items-center mb-6">
        <h1 class="text-3xl font-bold mb-2">Pembukuan</h1>
        <div class="flex items-center">

            <div class="flex items-center mr-4 ">
                <select
                    class="form-select me-2 border border-gray-300 p-2 rounded-lg shadow-sm bg-white dark:bg-zinc-700"
                    wire:model.live="selectedMonth">
                    <option value="" disabled selected>Pilih Bulan</option>
                    <option value="semua bulan">Semua Bulan</option>
                    @foreach (range(1, 12) as $month)
                        <option value="{{ $month }}" {{ $month == $selectedMonth ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                        </option>
                    @endforeach
                </select>

                <select
                    class="form-select me-2 border border-gray-300 p-2 rounded-lg shadow-sm bg-white dark:bg-zinc-700"
                    wire:model.live="selectedYear">
                    <option value="" disabled selected>Pilih Tahun</option>
                    @foreach (range(date('Y') - 25, date('Y')) as $year)
                        <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
                <select
                    class="form-select me-2 border border-gray-300 p-2 rounded-lg shadow-sm bg-white dark:bg-zinc-700"
                    wire:model.live="selectedBank">
                    <option value="" disabled selected>Pilih Bank</option>
                    <option value="semua bank">Kas Umum</option>
                    <option value="kas komite">Kas Komite</option>

                    @foreach ($dropdownBank as $bank)
                        <option value="{{ $bank }}">
                            {{ $bank == 'DPP' ? 'DPM' : ($bank == 'SPP' ? 'SOPM' : $bank) }}
                        </option>
                    @endforeach
                </select>



            </div>
            <button onclick="printDiv('printPembukuan')"
                class="focus:outline-none text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block me-1" viewBox="0 0 24 24"
                    fill="currentColor">
                    <path
                        d="M6 9V4a2 2 0 012-2h8a2 2 0 012 2v5h1a2 2 0 012 2v6a2 2 0 01-2 2h-1v3a2 2 0 01-2 2H8a2 2 0 01-2-2v-3H5a2 2 0 01-2-2v-6a2 2 0 012-2h1zm2-5v5h8V4H8zm8 16v-3H8v3h8zM5 11v6h14v-6H5z" />
                </svg>
                Cetak Dokumen
            </button>
            <button onclick="printDiv('berita_acara_print')"
                class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block me-1" viewBox="0 0 24 24"
                    fill="currentColor">
                    <path
                        d="M6 9V4a2 2 0 012-2h8a2 2 0 012 2v5h1a2 2 0 012 2v6a2 2 0 01-2 2h-1v3a2 2 0 01-2 2H8a2 2 0 01-2-2v-3H5a2 2 0 01-2-2v-6a2 2 0 012-2h1zm2-5v5h8V4H8zm8 16v-3H8v3h8zM5 11v6h14v-6H5z" />
                </svg>
                Cetak Berita Acara
            </button>
        </div>
    </div>

    @if($selectedBank == null || $selectedBank == 'semua bank'|| $selectedBank == 'kas komite')
        @include('livewire.pembukuan.component.total_table_all')
    @elseif( $selectedBank == 'MAHAD')
        @include('livewire.pembukuan.component.total_table_mahad')
    @else
        @include('livewire.pembukuan.component.total_table_specific')
    @endif

    <div>

        @if ($selectedBank == null || $selectedBank == 'semua bank')
            @include('livewire.pembukuan.component.table_all')
        @elseif ($selectedBank == 'kas komite')
            @include('livewire.pembukuan.component.table_komite')
        @elseif ($selectedBank == 'MAHAD')
            @include('livewire.pembukuan.component.table_mahad')
        @else
            @include('livewire.pembukuan.component.table_else')
        @endif

    </div>

    <div id="berita_acara_print" class="hidden" style="width: 210mm; height: 297mm; margin: 0 auto; color: black;">
        <div class="flex justify-between items-center py-4 px-9 mx-5">
            <img src="{{ asset('images/logo_warna.png') }}" alt="logo man" class="w-25 h-25">
            <div class="justify-center items-center text-align-center text-center mr-9 pr-9"
                style="font-family: 'Times New Roman', Times, serif; color: black;">
                <h1 class="text-xl font-bold">KOMITE MADRASAH ALIYAH NEGERI TLOGO</h1>
                <h1 class="text-xl font-bold">KECAMATAN KANIGORO KABUPATEN BLITAR</h1>
                <h1>Jl. Raya Gaprang PO BOX 113 No. 32 Kanigoro Blitar</h1>
                <h1>No. Telp (0332)804047</h1>
            </div>
        </div>
        <div class="h-2 bg-gray-900 mb-4">
            <hr>
        </div>
        <div class="items-center text-align-center text-center" style="font-family: 'Times New Roman', Times, serif; color: black;">
            @if ($bankName == 'all' || $bankName == 'semua bank')
                <h1 class="font-bold">BUKU KAS UMUM</h1>
            @else
                <h1 class="font-bold">BUKU KAS {{ strtoupper($bankName) }}</h1>
            @endif

            <h1 class="mb-8">NO. A20/KMT.01/3/2025</h1>
            @if ($bankName == 'all' || $bankName == 'semua bank')
                <h1 class="text-left mb-8 py-4"> PADA HARI INI ___________, _________________ BUKU KAS UMUM KOMITE MAN
                    1
                    BLITAR
                    TAHUN AJARAN
                    2024/2025 DITUTUP DALAM KEADAAN SEBAGAI BERIKUT : </h1>
            @else
                <h1 class="text-left mb-8 py-4"> PADA HARI INI ___________, _________________
                    {{ strtoupper($bankName) }} KOMITE MAN 1
                    BLITAR
                    TAHUN AJARAN
                    2024/2025 DITUTUP DALAM KEADAAN SEBAGAI BERIKUT : </h1>
            @endif

            <table class="mt-8 mb-8 w-full" style="color: black;">
                @php
                    function dataTotal($nominal, $bank_list)
                    {
                        $total = $nominal * ($bank_list / 100);
                        return toRupiah($total);
                    }
                    function totalSaldo($saldoAwal, $saldoPemasukan, $saldoPengenluaran, $bank_list)
                    {
                        $totalAwal = $saldoAwal * ($bank_list / 100);
                        $totalPemasukan = $saldoPemasukan * ($bank_list / 100);
                        $totalPengeluaran = $saldoPengenluaran;
                        $total = $totalAwal + $totalPemasukan - $totalPengeluaran;
                        return toRupiah($total);
                    }
                @endphp
                <thead>
                    <tr>
                        <th class="border border-black text-xs p-1">NO</th>
                        <th class="border border-black text-xs p-1">URAIAN</th>
                        <th class="border border-black text-xs p-1">SALDO TAHUN LALU</th>
                        <th class="border border-black text-xs p-1">PENERIMAAN TAHUN BERJALAN</th>
                        <th class="border border-black text-xs p-1">PENGELUARAN TAHUN BERJALAN</th>
                        <th class="border border-black text-xs p-1">SALDO AKHIR</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($banks as $key => $bank)
                        <tr>
                            <td class="border border-black text-xs p-1">{{ $key + 1 }}</td>
                            <td class="border border-black text-xs p-1">{{ $bank->jenis }}</td>
                            <td class="border border-black text-xs p-1">
                                @if ($bank->jenis == 'DPP')
                                    {{ toRupiah($totalSaldoAwalPemasukanDpp) }}
                                @elseif($bank->jenis == 'SPP')
                                    {{ toRupiah($totalSaldoAwalPemasukanSpp) }}
                                @elseif($bank->jenis == 'Tabungan')
                                    {{ toRupiah($totalSaldoAwalPemasukanTabungan) }}
                                @elseif($bank->jenis == 'MAHAD')
                                    {{ toRupiah($totalSaldoAwalPemasukanMahad) }}
                                @endif
                            </td>
                            <td class="border border-black text-xs p-1">
                                @if ($bank->jenis == 'DPP')
                                    {{ toRupiah($totalJumlahPemasukanDpp) }}
                                @elseif($bank->jenis == 'SPP')
                                    {{ toRupiah($totalJumlahPemasukanSpp) }}
                                @elseif($bank->jenis == 'Tabungan')
                                    {{ toRupiah($totalJumlahPemasukanTabungan) }}
                                @elseif($bank->jenis == 'MAHAD')
                                    {{ toRupiah($totalJumlahPemasukanMahad) }}
                                @endif
                            </td>
                            <td class="border border-black text-xs p-1">
                                @if (isset($totalJumlahPengeluaran[$key + 1]))
                                    {{ toRupiah($totalJumlahPengeluaran[$key + 1]) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border border-black text-xs p-1">
                                @if (isset($totalJumlahPengeluaran[$key + 1]))
                                    @if ($bank->jenis == 'DPP')
                                        {{ toRupiah($totalJumlahPemasukanDpp + $totalSaldoAwalPemasukanDpp - $totalJumlahPengeluaran[$key + 1]) }}
                                    @elseif($bank->jenis == 'SPP')
                                        {{ toRupiah($totalJumlahPemasukanSpp + $totalSaldoAwalPemasukanSpp - $totalJumlahPengeluaran[$key + 1]) }}
                                    @elseif($bank->jenis == 'Tabungan')
                                        {{ toRupiah($totalJumlahPemasukanTabungan + $totalSaldoAwalPemasukanTabungan) }}
                                    @elseif($bank->jenis == 'MAHAD')
                                        {{ toRupiah($totalJumlahPemasukanMahad + $totalSaldoAwalPemasukanMahad - $totalJumlahPengeluaran[$key + 1]) }}
                                    @endif
                                @else
                                    @if ($bank->jenis == 'DPP')
                                        {{ toRupiah($totalJumlahPemasukanDpp + $totalSaldoAwalPemasukanDpp) }}
                                    @elseif($bank->jenis == 'SPP')
                                        {{ toRupiah($totalJumlahPemasukanSpp + $totalSaldoAwalPemasukanSpp) }}
                                    @elseif($bank->jenis == 'Tabungan')
                                        {{ toRupiah($totalJumlahPemasukanTabungan + $totalSaldoAwalPemasukanTabungan) }}
                                    @elseif($bank->jenis == 'MAHAD')
                                        {{ toRupiah($totalJumlahPemasukanMahad + $totalSaldoAwalPemasukanMahad) }}
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" class="border border-black text-xs p-1">TOTAL</td>
                        <td class="border border-black text-xs p-1">{{ toRupiah($totalJumlahSaldoAwal) }}</td>
                        <td class="border border-black text-xs p-1">{{ toRupiah($totalSemuaPemasukan) }}</td>
                        <td class="border border-black text-xs p-1">{{ toRupiah($totalSemuaPengeluaran) }}</td>
                        <td class="border border-black text-xs p-1">
                            {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan + $totalSemuaPengeluaran) }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($bankName == 'all' || $bankName == 'semua bank')
                <h1 class="text-left py-4">DEMIKIAN BERITA ACARA PENUTUPAN BUKU KAS UMUM INI DIBUAT, UNTUK DIPERGUNAKAN
                    SEBAGAIMANA
                    MESTINYA, DAN APABILA ADA KEKELIRUAN AKAN DITINJAU KEMBALI.
                </h1>
            @else
                <h1 class="text-left py-4">DEMIKIAN BERITA ACARA PENUTUPAN {{ strtoupper($bankName) }} INI DIBUAT,
                    UNTUK DIPERGUNAKAN
                    SEBAGAIMANA
                    MESTINYA, DAN APABILA ADA KEKELIRUAN AKAN DITINJAU KEMBALI.
                </h1>
            @endif

            <div class="flex justify-between items-center mt-8 px-8 py-9" style="color: black;">
                <div class="text-center">
                    <h1 class="text-lg">MENGETAHUI,</h1>
                    <h1 class="text-lg mb-8">KETUA</h1>
                    <div class="py-7"></div>
                    <h1 class="text-lg">H. IMRON ROSADY</h1>
                </div>
                <div class="text-center">
                    <h1 class="text-lg">BLITAR, _______________</h1>
                    <h1 class="text-lg mb-8">BENDAHARA</h1>
                    <div class="py-7"></div>
                    <h1 class="text-lg">PRAPTI MAHMUDAH</h1>
                </div>
            </div>
        </div>
    </div>

    <div id="printPembukuan" class="hidden" style="color: black;">
        <div style="font-family: 'Times New Roman', Times, serif; color: black;">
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



            @if ($selectedBank == null || $selectedBank == 'semua bank' || $selectedBank == 'kas komite')
                @include('livewire.pembukuan.component.all_table_print')
            @elseif($selectedBank == 'MAHAD')
                @include('livewire.pembukuan.component.mahad_table_print')
            @else
                @include('livewire.pembukuan.component.else_table_print')
            @endif
        </div>
        <p style="font-family: 'Times New Roman', Times, serif; color: black;" class="text-left my-2">
            Pada hari ini .......... Buku Kas {{ $bankName == 'all' || $bankName == 'semua bank' ? 'Umum' : strtoupper($bankName) }} MAN 1
            Blitar Tahun Ajaran 2024/2025
        </p>
        <p style="font-family: 'Times New Roman', Times, serif; color: black;" class="text-left mb-2">
            ditutup dalam keadaan sebagai berikut.
        </p>


        @if($selectedBank == '' || $selectedBank == 'kas komite' || $selectedBank == 'semua bank' || $selectedBank == 'all')
            @include('livewire.pembukuan.component.total_table_all_print')
        @elseif($selectedBank == 'MAHAD')
            
            @include('livewire.pembukuan.component.total_table_mahad_print')
        @else
            @include('livewire.pembukuan.component.total_table_specific_print')
        @endif
        <div style="font-family: 'Times New Roman', Times, serif; color: black;"
            class="flex justify-between items-center mt-3 px-8 py-3">
            <div class="text-center">
            <h1 class="" style="color: black;">MENGETAHUI,</h1>
            <h1 class="mb-8" style="color: black;">KETUA</h1>
            <div class="py-7"></div>

            <h1 class="" style="color: black;">H. IMRON ROSADY</h1>
            </div>
            <div class="text-center">
            <h1 class="" style="color: black;">BLITAR, _______________</h1>
            <h1 class="mb-8" style="color: black;">BENDAHARA</h1>
            <div class="py-7"></div>

            <h1 class="" style="color: black;">PRAPTI MAHMUDAH</h1>
            </div>
        </div>

    </div>

    <script>
        $(document).ready(function() {
            $(".yearpicker").yearpicker();

            $('.dataTableClass_for_pembukuan').DataTable({
                dom: '<"flex mb-4 "<" "f> <""l>   <"flex-grow"B>> t <"row py-4"<"col-md-6"i><"col-md-6 text-end"p>>',
                stripeClasses: [],
                destroy: true,
                language: {
                    search: "Cari: ",

                },
                lengthMenu: [10, 25, 50, 100],
                pageLength: 10,
                ordering: false,

            });


        });

        function printDiv(divId) {
            let printContent = document.getElementById(divId).innerHTML;
            let originalContent = document.body.innerHTML;
            // Create a hidden print-only container
            let printArea = document.createElement("div");
            printArea.id = "print-area";
            printArea.innerHTML = printContent;
            document.body.appendChild(printArea);

            // Add print styles to hide everything else
            let style = document.createElement("style");
            style.innerHTML = `
            @media print {
            body * { visibility: hidden; }
            #print-area, #print-area * { visibility: visible; }
            #print-area {
                position: absolute;
                top: 0;
            
                width: 100%; /* Adjust width as needed */
   
                margin: 0 auto;
                padding: 0;
                text-align: center; /* Ensure text is centered */
            }
        }
        `;
            document.head.appendChild(style);

            // Trigger print
            window.print();

            // Cleanup after printing
            setTimeout(() => {
                document.body.removeChild(printArea);
                document.head.removeChild(style);
                window.livewire.emit('refreshComponent'); // Refresh Livewire component
            }, 500); // Mengembalikan halaman ke tampilan awal
        }
    </script>


</div>
