<div>


    <div class="sm:flex sm:justify-between sm:items-center mb-6">
        <h1 class="text-3xl font-bold mb-2">Rekap data pemasukan</h1>
        <div class="flex items-center">
            <select class="form-select me-2 border border-gray-300 p-2.5 rounded-lg shadow-sm bg-white dark:bg-zinc-700"
                wire:model.live="selectJenis">
                <option value="" disabled selected>Pilih Jenis</option>
                <option value="harian">Harian</option>
                <option value="mingguan">Mingguan</option>
                <option value="bulanan">Bulanan</option>

            </select>

            @if ($selectJenis == 'harian')
                <input type="date" value="{{ request('pembayaran_bulan') }}" name="pembayaran_bulan"
                    id="pembayaran_bulan" class=" p-2 w-full border border-gray-300 rounded-lg"
                    value="{{ now()->format('Y-m-d') }}" wire:model.live="selectedDate">
            @elseif($selectJenis == 'bulanan')
                <input type="month" value="{{ request('pembayaran_bulan') }}" name="pembayaran_bulan"
                    id="pembayaran_bulan" class=" p-2 w-full border border-gray-300 rounded-lg"
                    value="{{ now()->format('Y-m') }}" wire:model.live="selectedMonth">
            @else
                <input type="week" value="{{ request('pembayaran_bulan') }}" name="pembayaran_bulan"
                    id="pembayaran_bulan" class=" p-2 w-full border border-gray-300 rounded-lg"
                    value="{{ now()->format('Y-W') }}" wire:model.live="selectedWeek">
            @endif

            {{-- <button wire:click="submitSelectedDate()"
                class="focus:outline-none flex ml-2 cursor-pointer text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block me-1" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path
                        d="M17.414 2.586a2 2 0 010 2.828l-10 10a2 2 0 01-.878.516l-4 1a1 1 0 01-1.265-1.265l1-4a2 2 0 01.516-.878l10-10a2 2 0 012.828 0zm-3.707 3.707L5 15l-.707-.707 8.707-8.707.707.707z" />
                </svg>
                Sesuaikan
            </button> --}}





        </div>
    </div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <div class="p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md" style="width:120%">
        <table class="dataTableClass text-sm text-left text-gray-500 dark:text-gray-400" >
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th style="text-align: center !important">No</th>
                    <th style="text-align: center !important">Tanggal Bayar</th>
                    <th>Nama Siswa</th>
                    <th style="text-align: center !important">Kelas</th>
                    <th style="text-align: center !important">Pembayaran Bulan</th>
                    <th style="text-align: center !important">Pembayaran ke</th>
                    <th style="text-align: center !important">Spp</th>
                    <th style="text-align: center !important">Tabungan</th>
                    <th style="text-align: center !important">Dpp</th>
                    <th>Teller</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pemasukans as $item)
                    <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td style="text-align: center !important">{{ $item->id }}</td>
                        <td style="text-align: center !important">{{ $item->created_at }}</td>
                        <th scope="row"
                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $item->siswa->nama }}</th>
                        <td style="text-align: center !important">

                            {{ $item->siswa->kelas->tingkatan }} {{ $item->siswa->kelas->kelas }}
                        </td>
                        <td style="text-align: center !important">
                            {{ \Carbon\Carbon::parse($item->pembayaran_bulan)->translatedFormat(' M Y') }}</td>
                        <td style="text-align: center !important">{{ $item->pembayaranKe }}</td>
                        <td style="text-align: center !important ">{{ toRupiah($item->spp) }}</td>
                        <td style="text-align: center !important">{{ toRupiah($item->tabungan) }}</td>
                        <td style="text-align: center !important">{{ toRupiah($item->dpp) }}</td>
                        <td style="text-align: left !important">{{ $item->user->name }}</td>

                        <td>
                            <a href="{{ route('pemasukan.show', $item->id) }}"
                                class="text-blue-500 hover:text-blue-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M10 3C5.58 3 2.05 6.11 1 10c1.05 3.89 4.58 7 9 7s7.95-3.11 9-7c-1.05-3.89-4.58-7-9-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-8a3 3 0 100 6 3 3 0 000-6z" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
               

            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold">{{ toRupiah($this->totalDataPemasukan['spp']) }}</td>
                    <td style="font-weight: bold">{{ toRupiah($this->totalDataPemasukan['tabungan']) }}</td>
                    <td style="font-weight: bold">{{ toRupiah($this->totalDataPemasukan['dpp']) }}</td>
                    <td style="font-weight: bold">Total {{ toRupiah($this->totalDataPemasukan['total']) }}</td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                <tr>
                    <td></td>
                    <td style="font-weight: bold">Jumlah Pembayaran</td>
                    <td></td>
                    <td></td>
                  
                    <td style="font-weight: bold">Tunai</td>
                    <td style="font-weight: bold">Transfer</td>
                    <td style="font-weight: bold"></td>
                    <td style="font-weight: bold"></td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                <tr>
                    <td></td>
                    <td>Jumlah Pembayaran SPP</td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['totalTunai']['spp']) }}</td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['totalNonTunai']['spp']) }}</td>
                    <td style="font-weight: bold"></td>
                    <td style="font-weight: bold"></td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                <tr>
                    <td></td>
                    <td>Jumlah Pembayaran DPP</td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['totalTunai']['dpp']) }}</td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['totalNonTunai']['dpp']) }}</td>
                    <td style="font-weight: bold"></td>
                    <td style="font-weight: bold"></td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                <tr>
                    <td></td>
                    <td>Jumlah Pembayaran Tabungan</td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['totalTunai']['tabungan']) }}</td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['totalNonTunai']['dpp']) }}</td>
                    <td style="font-weight: bold"></td>
                    <td style="font-weight: bold"></td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                <tr>
                    <td></td>
                    <td>Total Jumlah Pembayaran</td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['jumlahTunai']) }}</td>
                    <td style="font-weight: bold">{{ toRupiah($listDataTotal['jumlahNonTunai']) }}</td>
                    <td style="font-weight: bold"></td>
                    <td style="font-weight: bold"></td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                {{-- <tr>
                    <td></td>
                    <td>Jumlah Pembayaran Transfer</td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold">{{ toRupiah(0) }}</td>
                    <td style="font-weight: bold">{{ toRupiah(0) }}</td>
                    <td style="font-weight: bold"></td>
                    <td style="font-weight: bold"></td>
                    
                    <td colspan="2"></td>
                    
                </tr> --}}
                <tr>
                    <td></td>
                    <td>Total</td>
                    <td></td>
                    <td></td>
                    <td style="font-weight: bold" >{{ toRupiah($listDataTotal['jumlahTotal']) }}</td>
                    <td style=""></td>
                    <td style=""></td>
                    <td style=""></td>
                    
                    <td colspan="2"></td>
                    
                </tr>
                
            </tfoot>

        </table>
    </div>
</div>
