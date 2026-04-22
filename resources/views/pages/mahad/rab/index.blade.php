<x-layouts.app :title="__('RAB Mahad')">

    <x-template.failed-alert title="Rab Mahad" />

    <div id="myModal" onclick="if (event.target === this) closeModal()"
        class="addModal fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <!-- Modal Content -->
        <div
            class="bg-white dark:bg-zinc-800 dark:bg-zinc-800 max-h-[80vh] overflow-y-auto rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Kategori Baru</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-100 text-xl">&times;</button>
            </div>

            <!-- Modal Body -->
            <form action="{{ route('mahad.rab.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <label for="jumlah" class="block text-sm font-medium text-gray-400">Nama Kategori</label>
                    <input type="text" name="kategori" placeholder="Masukkan nama kategori baru"
                        class="w-full border rounded px-3 py-2" />
                    <input type="text" name="jenis_rab" class="hidden" value="mahad" />
                    <!-- Bisa tambah field sebanyak yang kamu mau -->
                </div>
                <div class="mt-6 text-right">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="myModalImport" onclick="if (event.target === this) closeModal()"
        class="addModal fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <!-- Modal Content -->
        <div
            class="bg-white dark:bg-zinc-800 dark:bg-zinc-800 max-h-[80vh] overflow-y-auto rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Import data</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-100 text-xl">&times;</button>
            </div>

            <!-- Modal Body -->
            <form action="{{ route('mahad.rab.importRabData') }}" method="POST" enctype="multipart/form-data"
                class="flex items-center space-x-2">
                @csrf
                <input type="file" name="file" placeholder="Masukkan data siswa dengan format .xlsx" required
                    class="block w-full p-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 dark:bg-gray-700 dark:border-gray-600 focus:outline-none">
                <button type="submit"
                    class="w-40 mr-2 focus:outline-none cursor-pointer text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    Import
                </button>
            </form>
        </div>
    </div>



    <x-template.success-alert title="Kategori" />

    <div id="myNotification" onclick="if (event.target === this) closeModal()"
        class="addModal fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

        <!-- Modal Content -->
        <div
            class="bg-white dark:bg-zinc-800 dark:bg-zinc-800 max-h-[80vh] overflow-y-auto rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Notifikasi Pengeluaran Mahad</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-100 text-xl">&times;</button>
            </div>

            @if (count($notifikasi) === 0)
                <div class="flex flex-col items-center justify-center h-86">
                    <img src="{{ asset('images/notifvector.png') }}" alt="No Data" class="w-100 h-80">
                    <p class="text-gray-500 dark:text-white">Tidak ada notifikasi</p>
                </div>
            @endif



            @foreach ($notifikasi as $item)
                <a href="{{ route('rab.showUraian', $item['id']) }}">
                    <div href="{{ route('rab.showUraian', $item['id']) }}"
                        class="shadow-lg mb-2 cursor-pointer hover:bg-gray-100 dark:bg-zinc-800 dark:hover:bg-zinc-700 max-h-[80vh] overflow-y-auto rounded-lg p-6 w-full max-w-md">
                        <p>{{ $item['uraian'] }}</p>
                        <p class="text-sm text-gray-500">{{ $item['kategori'] }} / {{ $item['sub_kategori'] }}</p>
                        <hr class="my-2">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full mr-2"
                                style="background-color: {{ $item['status'] === 'Mendekati batas maksimal' ? 'yellow' : ($item['status'] === 'Mencapai batas maksimal' ? 'orange' : 'red') }};"></span>
                            <p>{{ $item['status'] }}</p>
                        </div>

                    </div>
                </a>
            @endforeach
        </div>
    </div>



    <div class="sm:flex sm:justify-between sm:items-center">
        <h1 class="text-3xl font-bold mb-2">Rencana Anggaran Mahad</h1>

        <div class="flex">
            <x-template.button-with-icon title="All Data" color="indigo" onclick="showAlldata()"
        icon="<path fill='currentColor' d='M12 2H6C4.9 2 4 2.9 4 4V16C4 17.1 4.9 18 6 18H12C13.1 18 14 17.1 14 16V4C14 2.9 13.1 2 12 2ZM6 0C3.79 0 2 1.79 2 4V16C2 18.21 3.79 20 6 20H12C14.21 20 16 18.21 16 16V4C16 1.79 14.21 0 12 0H6ZM8 6H10V8H8V6ZM8 10H10V12H8V10ZM8 14H10V16H8V14Z'/>" />
            
        <div class="ml-4"></div>
        <x-template.button-with-icon title="Rekap RAB" color="fuchsia"
                onclick="location.href='{{ route('mahad.rab.showRekap', ['id' => 'all']) }}'"
                icon="<path fill='currentColor' d='M6 2H14C15.1 2 16 2.9 16 4V16C16 17.1 15.1 18 14 18H6C4.9 18 4 17.1 4 16V4C4 2.9 4.9 2 6 2ZM6 0C3.79 0 2 1.79 2 4V16C2 18.21 3.79 20 6 20H14C16.21 20 18 18.21 18 16V4C18 1.79 16.21 0 14 0H6ZM8 6H12V8H8V6ZM8 10H12V12H8V10ZM8 14H12V16H8V14Z'/>" />
            <div class="mx-2"></div>
            <div class="relative">
                <x-template.button-with-icon title="Notifikasi" color="blue" onclick="openModalNotif()"
                    icon="<path fill='currentColor' d='M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zm0 18a2 2 0 002-2H8a2 2 0 002 2z'/>" />
                @if (count($notifikasi) > 0)
                    <span class="absolute top-2 left-3 w-3 h-3 bg-red-600 rounded-full"></span>
                @endif
            </div>

            <div class="mx-2"></div>
            @if (!$kategoris->isEmpty())
                <x-template.button-with-icon title="Import" color="teal" onclick="openModalImport()"
                    icon="<path fill='currentColor' d='M12 2a5 5 0 00-5 5v3H5l7 7 7-7h-2V7a5 5 0 00-5-5zm-1 14h2v2h-2z'/>" />
                <div class="mx-2"></div>
            @endif
            <x-template.button-with-icon title="Tambah" color="green" onclick="openModal()"
                icon="<path fill='currentColor' fill-rule='evenodd' d='M10 3a1 1 0 011 1v6h6a1 1 0 110 2h-6v6a1 1 0 01-2 0v-6H4a1 1 0 110-2h6V4a1 1 0 011-1z' clip-rule='evenodd'/>" />
        </div>


    </div>
    @if ($kategoris->isEmpty())
        <div class="flex flex-col items-center justify-center h-86">
            <img src="{{ asset('images/empty.png') }}" alt="No Data" class="w-80 h-80">
            <p class="text-gray-500">Data kategori masih kosong</p>
            <button onclick="openModalImport()" class="mt-2 bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded">
                Import Data
            </button>
        </div>
    @endif
    <div class="flex w-full flex-1 flex-col gap-4 rounded-xl my-8 ">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            @foreach ($kategoris as $kategori)
                <div class="ketegori-data" data-kategori="{{ $kategori->kategori }}" data-id="{{ $kategori->id }}">
                    <x-template.card-01 title="{{ $kategori->kategori }}" desk="" :image="asset('images/Shopping.svg')"
                        :edit="route('rab.update', $kategori->id)" :route="route('rab.show', $kategori->id)" />
                </div>
            @endforeach

        </div>
    </div>

    <div id="exportRab" style="width:130%" class="hidden p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">  
        <table  class="dataTableClass_no_pagination  w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="w-100">Tanggal</th>
                    <th>Uraian</th>
                    <th>Vol</th>
                    <th>Sat</th>
                    <th>Biaya/Sat</th>
                    <th>Jml Biaya</th>
                    <th>Usulan</th>
                    <th>KOMITE</th>
                    <th>SALDO</th>
                </tr>
            </thead>
    
    
    
            <tbody>
    
                @foreach ($kategoris as $kategori)
                    <tr>
                        <td  style="text-align: center">{{ $kategori->kategori }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    @if($subs != null)
                    @foreach ($subs->where('kategori_rabs_id', $kategori->id) as $subKategori)
    
                        @php
                            $totalDanaSub = $totalMoneySubKategori[$subKategori->id] ?? 0;
                        @endphp
                                <tr>
                                    <td style="width: 15%" >{{ $subKategori->sub_kategori }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                             
                                </tr>
                        <tr>
                            <td>Jumlah Komite </td>
                            <td></td>
                            <td>1</td>
                            <td>tahun</td>
                            <td>{{ toRupiah($totalDanaSub) }}</td>
                            <td>{{ toRupiah($totalDanaSub) }}</td>
                            <td>{{ toRupiah($totalDanaSub) }}</td>
                            <td></td>
                            <td>{{ toRupiah($totalDanaSub) }}</td>
                        </tr>
                        {{-- {{ $pengeluaran->uraianKegiatan->subKategoriRab->kategori->kategori }} --}}
    
                        @php
                            $totalDana = $totalDanaSub;
                            $totalPengeluaran = 0;
    
                        @endphp
                        @foreach ($pengeluarans->where('uraianKegiatan.subKategoriRab.sub_kategori', $subKategori->sub_kategori) as $pengeluaran)
                            @php
                                $totalDana -= $pengeluaran->jumlah;
                                $totalPengeluaran += $pengeluaran->jumlah;
                            @endphp    
                        <tr>
                                <td>{{ $pengeluaran->created_at }}</td>
                                <td>{{ $pengeluaran->uraianKegiatan->uraian_kegiatan }}</td>
    
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ toRupiah($pengeluaran->jumlah) }}</td>
                                <td>{{ toRupiah($totalDana) }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Total</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>{{ toRupiah($totalPengeluaran) }}</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                    @endif
                @endforeach
            </tbody>
    
          
    
        </table>
        </div>

    <script>
        $(document).on('click', '.btn-edit-bank', function() {
            var row = $(this).closest('tr');
            $('#id').val(row.data('id'));
            $('#edit-jenis').val(row.data('jenis'));
            $('#edit-presentase').val(row.data('presentase'));
            $('#edit-bank-modal').removeClass('hidden');
            $('#editForm').attr('action', '/rab/bank/');
        });
    </script>
    <script>
                function showAlldata(){
            if (document.getElementById('exportRab').classList.contains('hidden')) {
                document.getElementById('exportRab').classList.remove('hidden');
            } else {
                document.getElementById('exportRab').classList.add('hidden');
            }
   
        }

        function openModal() {
            document.getElementById('myModal').classList.remove('hidden');
            document.getElementById('myModal').classList.add('flex');
        }
        function openModalImport() {
            document.getElementById('myModalImport').classList.remove('hidden');
            document.getElementById('myModalImport').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('myModal').classList.add('hidden');
            document.getElementById('myModal').classList.remove('flex');
            document.getElementById('myNotification').classList.add('hidden');
            document.getElementById('myNotification').classList.remove('flex');
            document.getElementById('myModalImport').classList.add('hidden');
            document.getElementById('myModalImport').classList.remove('flex');
        }

        function openModalNotif() {
            document.getElementById('myNotification').classList.remove('hidden');
            document.getElementById('myNotification').classList.add('flex');
        }
    </script>



</x-layouts.app>
