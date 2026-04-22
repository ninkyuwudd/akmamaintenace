<div>
    <x-template.success-alert title="Siswa" />

    {{-- Nothing in the world is as soft and yielding as water. --}}
    <div class="sm:flex sm:justify-between sm:items-center mb-8">
        <h1 class="text-3xl font-bold mb-2">Detail Siswa</h1>


        <div class="flex items-center">
            <x-template.button-with-icon title="Format Keringanan" color="green"
                onclick="printDiv('formatPengajuanKeringanan')"
                icon="<path fill='currentColor' d='M19 8h-1V4H6v4H5a2 2 0 00-2 2v8a2 2 0 002 2h14a2 2 0 002-2v-8a2 2 0 00-2-2zm-6 0H9V6h4v2zm6 10H5v-6h14v6zm-3-3H8v-2h8v2z' />" />
            <div class="mr-2"></div>
            @if (!$dataSiswa->anak_mahad)
                <x-template.button-with-icon title="Daftar Mahad" color="blue"
                    onclick="document.getElementById('myModalPendaftaran').classList.remove('hidden')"
                    icon="<path fill='currentColor' d='M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM8 6h8v2H8V6zm0 4h8v2H8v-2zm0 4h8v2H8v-2z' />" />
            @else
                <x-template.button-with-icon title="Keluar Mahad" color="red"
                    onclick="document.getElementById('myModalPengunduran').classList.remove('hidden')"
                    icon="<path fill='currentColor' d='M9 16.17L4.83 12 9 7.83V10h8v4h-8v2.17zM12 2a10 10 0 1010 10A10 10 0 0012 2z' />" />
            @endif
            <button wire:click="openedModalForm"
                class="flex ml-2 items-center focus:outline-none text-white dark:text-white bg-blue-500 hover:bg-blue-500 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-400">


                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path fill='currentColor'
                        d='M12.3 2.3a1 1 0 011.4 0l2 2a1 1 0 010 1.4l-9 9-3 1a1 1 0 01-1.3-1.3l1-3 9-9zm-8.1 9.7l1.6 1.6 8.5-8.5-1.6-1.6-8.5 8.5zm-.7 2.7l1.4-1.4-1.6-1.6-1.4 1.4-.3 1.1 1.1-.3z' />
                </svg>



                <span class="ml-1">Edit</span>

            </button>
        </div>
    </div>

    <div class="flex items-center p-5 justify-between bg-white dark:bg-zinc-700 rounded-lg shadow-md mb-4">
        <div class="flex items-center">
            <img class="w-30 rounded-sm mr-8"
                src="{{ Storage::exists('public/' . $dataSiswa->image) ? asset('storage/' . $dataSiswa->image) : asset('images/profile-empty.png') }}"
                alt="Profile avatar">
            <div>
                <h1 class="text-2xl font-bold mb-2">{{ $dataSiswa->nama }}</h1>

                <div class="flex items-start">
                    <div>
                        <div class="flex items-center mb-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mr-2 w-24">NIS</p>
                            <p class="text-sm font-bold dark:text-white w-full">: {{ $dataSiswa->no_hp }}</p>
                        </div>
                        <div class="flex items-center mb-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mr-2 w-24">Kelas</p>
                            <p class="text-sm font-bold dark:text-white w-full">:
                                {{ $dataSiswa->kelas_id ? $dataSiswa->kelas->tingkatan : '-' }}{{ $dataSiswa->kelas_id ? $dataSiswa->kelas->kelas : '-' }}
                            </p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mr-2 w-24">Status</p>
                            <p class="text-sm font-bold w-full">
                                :
                                @if ($dataSiswa->status === 'aktif')
                                    <span class="text-green-500 dark:text-green-400">Aktif</span>
                                @elseif ($dataSiswa->status === 'tidak-aktif')
                                    <span class="text-red-500 dark:text-red-400">Tidak Aktif</span>
                                @elseif ($dataSiswa->status === 'lulus')
                                    <span class="text-blue-500 dark:text-blue-400">Lulus</span>
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">Tidak Diketahui</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center mb-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mr-2 w-45">Tanggal Masuk</p>
                            <p class="text-sm font-bold dark:text-white w-full">:
                                {{ \Carbon\Carbon::parse($dataSiswa->tanggal_masuk)->translatedFormat('F d Y') }}</p>
                        </div>
                        @if ($dataSiswa->anak_mahad)
                            <div class=" w-30 items-center">
                                <div
                                    class="bg-gray-100 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-600 rounded-lg shadow-md p-2 text-center">
                                    <p class="text-sm font-bold text-green-700 dark:text-green-300">MAHAD</p>
                                </div>
                            </div>
                        @endif

                    </div>


                </div>



            </div>
        </div>
        <div class="flex items-start justify-center h-full ">

            <div class="flex flex-col justify-center p-3 border rounded-lg mr-2">
                <h1 class="text-xs font-bold mb-2">Kebutuhan DPP</h1>
                <span class="text-xs text-blue-500 dark:text-blue-400"> {{ toRupiah($dataSiswa->dpp) }}</span>
                <h1 class="text-xs mt-2 font-bold mb-2">Status</h1>

                @if (str_contains($statusDpp, 'Lunas'))
                    <span class="text-xs text-green-500 dark:text-green-400">{{ $statusDpp }}</span>
                @elseif (str_contains($statusDpp, 'Kurang'))
                    <span class="text-xs text-amber-500 dark:text-amber-400">{{ $statusDpp }}</span>
                @else
                    <span class="text-xs text-red-500 dark:text-red-400">{{ $statusDpp }}</span>
                @endif
            </div>
            {{-- <div class="flex flex-col justify-center p-3 border rounded-lg mr-2">
                <h1 class="text-xs font-bold mb-2">Status DPP</h1>

                @if (str_contains($statusDpp, 'Lunas'))
                    <span class="text-xs text-green-500 dark:text-green-400">{{ $statusDpp }}</span>
                @elseif (str_contains($statusDpp, 'Kurang'))
                    <span class="text-xs text-amber-500 dark:text-amber-400">{{ $statusDpp }}</span>
                @else
                    <span class="text-xs text-red-500 dark:text-red-400">{{ $statusDpp }}</span>
                @endif
            </div> --}}
            <div class="flex flex-col justify-center p-3 border rounded-lg mr-2">
                <h1 class="text-xs font-bold mb-2">Daftar Ulang Mahad</h1>
            
                <span class="text-xs text-teal-500 dark:text-teal-400"> 
                    {{ toRupiah($hargaPerkelas) }}
                </span>
                <h1 class="text-xs font-bold mt-2 mb-2">Status</h1>

                @if (str_contains($statusDaftar, 'Lunas'))
                    <span class="text-xs text-green-500 dark:text-green-400">{{ $statusDaftar }}</span>
                @elseif (str_contains($statusDaftar, 'Kurang'))
                    <span class="text-xs text-amber-500 dark:text-amber-400">{{ $statusDaftar }}</span>
                @else
                    <span class="text-xs text-red-500 dark:text-red-400">{{ $statusDaftar }}</span>
                @endif
            </div>
            {{-- <div class="flex flex-col justify-center p-3 border rounded-lg mr-2">
                <h1 class="text-xs font-bold mb-2">Status Daftar Ulang</h1>

                @if (str_contains($statusDaftar, 'Lunas'))
                    <span class="text-xs text-green-500 dark:text-green-400">{{ $statusDaftar }}</span>
                @elseif (str_contains($statusDaftar, 'Kurang'))
                    <span class="text-xs text-amber-500 dark:text-amber-400">{{ $statusDaftar }}</span>
                @else
                    <span class="text-xs text-red-500 dark:text-red-400">{{ $statusDaftar }}</span>
                @endif
            </div> --}}



        </div>
    </div>
    <div class="flex justify-between mb-4 items-start">
        <div class="w-3/5 items-ceter p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
            <div class="grid auto-rows-min gap-4 md:grid-cols-2 w-full">
                <div class="border p-4 rounded-lg shadow-md">
                    <div class="flex items-start mb-1">
                        <img src="{{ asset('images/dad.svg') }}" alt="Saldo Akhir" class="w-7 object-cover mr-2">
                        <div>
                            <h1 class="text-l font-bold mb-2">Nama Ayah</h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">{{ $dataSiswa->nama_ayah }}</p>
                            <h1 class="text-l font-bold mb-2">Pekerjaan & Penghasilan</h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $dataSiswa->pekerjaan_ayah == null ? '-' : $dataSiswa->pekerjaan_ayah }}</p>
                            <hr>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ torupiah($dataSiswa->penghasilan_ayah == null ? '0' : $dataSiswa->penghasilan_ayah) }}
                            </p>
                        </div>
                    </div>

                </div>

                <div class="border p-4 rounded-lg shadow-md">
                    <div class="flex items-start mb-2">
                        <img src="{{ asset('images/mom.svg') }}" alt="Saldo Akhir" class="w-7 object-cover mr-2">
                        <div>
                            <h1 class="text-l font-bold mb-2">Nama Ibu</h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">{{ $dataSiswa->nama_ibu }}</p>
                            <h1 class="text-l font-bold mb-2">Pekerjaan & Penghasilan</h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $dataSiswa->pekerjaan_ibu == null ? '-' : $dataSiswa->pekerjaan_ibu }}</p>
                            <hr>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ torupiah($dataSiswa->penghasilan_ibu == null ? '0' : $dataSiswa->penghasilan_ibu) }}
                            </p>
                        </div>
                    </div>

                </div>
                <div class="border p-4 rounded-lg shadow-md">
                    <div class="flex items-center mb-4 justify-between">
                        <div class="flex items-start">
                            <img src="{{ asset('images/phone.svg') }}" alt="Saldo Akhir" class="w-7 object-cover mr-2">
                            <div>
                                <h1 class="text-l font-bold mb-2">No Hp Wali</h1>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $dataSiswa->no_hp_wali }}</p>
                            </div>
                        </div>


                        <button class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded">
                            Copy
                        </button>
                    </div>

                </div>
                <div class="border p-4 rounded-lg shadow-md">
                    <div class="flex items-center mb-4 justify-between">
                        <div class="flex items-start">
                            <img src="{{ asset('images/phone_second.svg') }}" alt="Saldo Akhir"
                                class="w-7 object-cover mr-2">
                            <div>
                                <h1 class="text-l font-bold mb-2">No Hp Siswa</h1>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $dataSiswa->no_hp }}</p>
                            </div>
                        </div>


                        <button class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded">
                            Copy
                        </button>
                    </div>

                </div>




            </div>
            <div class="border p-4 rounded-lg shadow-md mt-4">
                <div class="flex items-start mb-4">
                    <img src="{{ asset('images/Address.svg') }}" alt="Saldo Akhir" class="w-7 object-cover mr-2">
                    <div>
                        <h1 class="text-l font-bold mb-2">Alamat </h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $dataSiswa->alamat }}</p>
                    </div>
                </div>

            </div>

        </div>
        <div class="mx-2"></div>
        <div class="w-2/5">
            <div class="border p-4 rounded-lg shadow-md bg-white dark:bg-zinc-700">
                <div class="flex items-start mb-4">
                    <img src="{{ asset('images/Bill.png') }}" alt="Saldo Akhir" class="w-7 object-cover mr-2">
                    <div class="w-full">
                        <h1 class="text-l font-bold mb-2">Pembayaran DPP</h1>
                        @if ($pemasukanDpp->isEmpty())
                            <div class="items-center text-center">
                                <img src="{{ asset('images/installpayment.png') }}" alt="No Data"
                                    class="w-50 h-50 mx-auto mb-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada data pembayaran DPP.</p>
                            </div>
                        @else
                            @foreach ($pemasukanDpp as $item)
                                <div class="flex justify-between items-center ">
                                    <div>{{ $item->created_at->translatedFormat('d F Y') }}</div>
                                    <div>{{ toRupiah($item->dpp) }}</div>
                                </div>
                                <hr class="mb-4">
                            @endforeach
                        @endif
                    </div>
                </div>

            </div>

            @if ($dataSiswa->anak_mahad)
                <div class="border mt-4 p-4 rounded-lg shadow-md bg-white dark:bg-zinc-700">
                    <div class="flex items-start mb-4">
                        <img src="{{ asset('images/Bill-1.png') }}" alt="Saldo Akhir" class="w-7 object-cover mr-2">
                        <div class="w-full">
                            <h1 class="text-l font-bold mb-2">Pembayaran Daftar Ulang Mahad</h1>
                            @if ($pemasukanDaftarUlangMahad->isEmpty())
                                <div class="items-center text-center">
                                    <img src="{{ asset('images/installpayment.png') }}" alt="No Data"
                                        class="w-50 h-50 mx-auto mb-2">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum membayar Daftar Ulang.
                                    </p>
                                </div>
                            @else
                                @foreach ($pemasukanDaftarUlangMahad as $item)
                                    <div class="flex justify-between items-center ">
                                        <div>{{ $item->created_at->translatedFormat('d F Y') }}</div>
                                        <div>
                                            {{ toRupiah($item->jas + $item->dpp_mahad + $item->kesehatan + $item->kitab) }}
                                        </div>
                                    </div>
                                    <hr class="mb-4">
                                @endforeach
                            @endif
                        </div>
                    </div>

                </div>
            @endif
        </div>
    </div>


    @include('livewire.siswa.components.pemasukan_table')
    <br>
    <hr>
    <br>
    @include('livewire.siswa.components.pemasukan_mahad_table')



    @if ($openModal)
        <div id="update-siswa-modal"
            class="addModal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30"
            onclick="if (event.target === this) this.classList.add('hidden')">
            <div class="bg-white dark:bg-zinc-700 rounded-lg px-10 py-4 rounded-lg shadow-lg w-full mx-36">
                <h2 class="text-xl  font-semibold mb-4">Update Siswa</h2>
                <form action="{{ route('pages.siswa.update', $dataSiswa->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center w-full">
                        <div class="mb-4 w-3/4 mr-2">
                            <label for="nama" class="block text-sm font-medium text-gray-400">Nama</label>
                            <input type="text" name="nama" id="nama" value="{{ $dataSiswa->nama }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4 w-1/4">
                            <label for="status" class="block text-sm font-medium text-gray-400">Status</label>
                            <select wire:model.live="selectedStatus" name="status" id="status" required
                                class="mt-1 p-2 w-full border border-gray-300 rounded bg-white text-gray-900 dark:bg-zinc-800 dark:text-gray-200 dark:border-gray-600">
                                <option value="">Pilih Status</option>
                                <option value="aktif" {{-- {{ $dataSiswa->kelas->id == $item->id ? 'selected' : '' }} --}}>
                                    Aktif
                                </option>
                                <option value="tidak-aktif" {{-- {{ $dataSiswa->kelas->id == $item->id ? 'selected' : '' }} --}}>
                                    Tidak Aktif
                                </option>

                                <option value="lulus" {{-- {{ $dataSiswa->kelas->id == $item->id ? 'selected' : '' }} --}}>
                                    Lulus
                                </option>

                            </select>
                        </div>
                    </div>


                    <div class="flex items-center w-full">
                        <div class="mb-4 w-1/4 mr-2">
                            <label for="tingkat" class="block text-sm font-medium text-gray-400">Tingkat</label>
                            <select name="tingkat" id="tingkat" wire:model.live="selectedTingkatan" required
                                class="mt-1 p-2 w-full border border-gray-300 rounded bg-white text-gray-900 dark:bg-zinc-800 dark:text-gray-200 dark:border-gray-600">
                                <option value="">Pilih Tingkat</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item }}" {{-- {{ $dataSiswa->kelas->id == $item->id ? 'selected' : '' }} --}}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4 w-1/4 mr-2">
                            <label for="kode_kelas" class="block text-sm font-medium text-gray-400">Tipe Kelas</label>
                            <select wire:model.live="selectedKelas" name="kode_kelas" id="kode_kelas" required
                                class="mt-1 p-2 w-full border border-gray-300 rounded bg-white text-gray-900 dark:bg-zinc-800 dark:text-gray-200 dark:border-gray-600">
                                <option value="">Pilih Tipe</option>
                                @foreach ($jenis_kelas as $item)
                                    <option value="{{ $item->kelas }}" {{-- {{ $dataSiswa->kelas->id == $item->id ? 'selected' : '' }} --}}>
                                        {{ $item->kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4 w-1/4">
                            <label for="nis" class="block text-sm font-medium text-gray-400">NIS</label>
                            <input type="number" name="nis" id="nis" value="{{ $dataSiswa->nis }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                        <div class=" w-1/4 mb-4 ml-2">
                            <label for="tanggal_masuk" class="block text-sm font-medium text-gray-400">Tanggal
                                Masuk</label>
                            <input type="date" name="tanggal_masuk" id="tanggal_masuk"
                                value="{{ $dataSiswa->tanggal_masuk }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                    </div>





                    <div class="flex item-center w-full">
                        <div class="mb-4 w-1/2 mr-2">
                            <label for="nama_ayah" class="block text-sm font-medium text-gray-400">Nama Ayah</label>
                            <input type="text" name="nama_ayah" id="nama_ayah"
                                value="{{ $dataSiswa->nama_ayah }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>

                        <div class="mb-4 w-1/2 mr-2">
                            <label for="pekerjaan_ayah"
                                class="block text-sm font-medium text-gray-400">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah"
                                value="{{ $dataSiswa->pekerjaan_ayah }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded">
                        </div>

                        <div class="mb-4 w-1/2">
                            <label for="penghasilan_ayah"
                                class="block text-sm font-medium text-gray-400">Penghasilan</label>
                            <input type="text" name="penghasilan_ayah" id="penghasilan_ayah"
                                value="{{ torupiah($dataSiswa->penghasilan_ayah == null ? 0 : $dataSiswa->penghasilan_ayah) }}"
                                oninput="formatRupiah(this)" class="mt-1 p-2 w-full border border-gray-300 rounded">
                        </div>

                    </div>

                    <div class="flex item-center w-full">

                        <div class="mb-4 w-1/2">
                            <label for="nama_ibu" class="block text-sm font-medium text-gray-400">Nama Ibu</label>
                            <input type="text" name="nama_ibu" id="nama_ibu" value="{{ $dataSiswa->nama_ibu }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4 w-1/2 ml-2">
                            <label for="pekerjaan_ibu"
                                class="block text-sm font-medium text-gray-400">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu"
                                value="{{ $dataSiswa->pekerjaan_ibu }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded">
                        </div>

                        <div class="mb-4 w-1/2 ml-2">
                            <label for="penghasilan_ibu"
                                class="block text-sm font-medium text-gray-400">Penghasilan</label>
                            <input type="text" name="penghasilan_ibu" id="penghasilan_ibu"
                                value="{{ torupiah($dataSiswa->penghasilan_ibu) }}" oninput="formatRupiah(this)"
                                class="mt-1 p-2 w-full border border-gray-300 rounded">
                        </div>
                    </div>


                    <div class="flex items-center w-full">
                        <div class="mb-4 w-1/5 mr-2">
                            <label for="no_hp" class="block text-sm font-medium text-gray-400">No Hp</label>
                            <input type="number" name="no_hp" id="no_hp" value="{{ $dataSiswa->no_hp }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4 w-1/5">
                            <label for="no_hp_wali" class="block text-sm font-medium text-gray-400">No HP Wali</label>
                            <input type="number" name="no_hp_wali" id="no_hp_wali"
                                value="{{ $dataSiswa->no_hp_wali }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4 w-3/5 ml-2">
                            <label for="alamat" class="block text-sm font-medium text-gray-400">Alamat</label>
                            <input type="text" name="alamat" id="alamat" value="{{ $dataSiswa->alamat }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" required>
                        </div>
                    </div>




                    <div class="flex items-center w-full mb-4">
                        <div class="flex items-center w-1/2">

                            <div class="mx-4">
                                <img id="image-preview" src="{{ asset('images/photo_dark.png') }}" alt="Preview"
                                    class="w-30 h-30 object-cover rounded dark:hidden">
                                <img id="image-preview-dark" src="{{ asset('images/photo_light.png') }}"
                                    alt="Preview" class="w-30 h-30 object-cover rounded hidden dark:block">
                            </div>
                            <div>
                                <label for="foto" class="block text-sm font-medium text-gray-400">Foto</label>
                                <input type="file" name="image" id="foto" accept="image/*"
                                    class="mt-1 p-2 w-full border border-gray-300 rounded"
                                    onchange="previewImage(event)">
                            </div>


                        </div>
                        <div class=" w-1/2">
                            <label for="dpp" class="block text-sm font-medium text-gray-400">DPP</label>
                            <input type="text" name="dpp" id="dpp"
                                value="{{ torupiah($dataSiswa->dpp) }}"
                                class="mt-1 p-2 w-full border border-gray-300 rounded" oninput="formatRupiah(this)">
                            {{-- <label for="anak_mahad" class="block text-sm font-medium text-gray-400">Daftar Mahad
                                ?</label>
                            <select name="anak_mahad" id="anak_mahad" required
                                class="mt-1 p-2 w-full border border-gray-300 rounded bg-white text-gray-900 dark:bg-zinc-800 dark:text-gray-200 dark:border-gray-600">
                                <option value="">Pilih</option>
                                <option value="true" {{ $dataSiswa->anak_mahad ? 'selected' : '' }}>Iya</option>
                                <option value="false" {{ !$dataSiswa->anak_mahad ? 'selected' : '' }}>Tidak</option>
                            </select> --}}
                        </div>

                    </div>


                    {{-- <div class="mb-4 w-full">

                        <div class="flex items-center">

                            <div class="mx-4">
                                <img id="image-preview" src="{{ asset('images/photo_dark.png') }}" alt="Preview"
                                    class="w-30 h-30 object-cover rounded dark:hidden">
                                <img id="image-preview-dark" src="{{ asset('images/photo_light.png') }}"
                                    alt="Preview" class="w-30 h-30 object-cover rounded hidden dark:block">
                            </div>
                            <div>
                                <label for="foto" class="block text-sm font-medium text-gray-400">Foto</label>
                                <input type="file" name="image" id="foto" accept="image/*"
                                    class="mt-1 p-2 w-full border border-gray-300 rounded"
                                    onchange="previewImage(event)">
                            </div>


                        </div>
                    </div> --}}

                    <div class="flex justify-end">
                        <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded mr-2"
                            onclick="document.getElementById('update-siswa-modal').classList.add('hidden')">Kembali</button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    @endif

    <div class="addModal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30 hidden"
        id="myModalPengunduran" onclick="if (event.target === this) this.classList.add('hidden')">
        <div class="bg-white dark:bg-zinc-700 rounded-lg px-10 py-4 rounded-lg shadow-lg w-full max-w-xl">
            <h2 class="text-xl  font-semibold mb-4">Pengunduran Diri Mahad</h2>

            <p class="text-gray-5mb-400 dark:text-gray-400 mb-2">Format pengajuan pengunduran diri</p>
            <a onclick="printDiv('formatPengajuan')" class="mb-4 cursor-pointer">Download format</a>
            <p class="text-gray-500 dark:text-gray-400 my-4">Apakah Anda yakin ingin mengundurkan
                <strong>{{ $dataSiswa->nama }}</strong> dari Ma'had Nurul
                Huda ?
            </p>
            <form action="{{ route('pages.siswa.updateMahadStatus', $dataSiswa->id) }}" method="POST">
                @csrf
                @method('PUT')
                {{-- <label for="anak_mahad" class="block text-sm font-medium text-gray-400">Daftar Mahad
                                ?</label> --}}
                <input name="anak_mahad" id="anak_mahad" required value={{ false }} readonly hidden
                    class="mt-1 p-2 w-full border border-gray-300 rounded bg-white text-gray-900 dark:bg-zinc-800 dark:text-gray-200 dark:border-gray-600">

                </input>

                <div class="flex justify-end mt-2">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded mr-2"
                        onclick="document.getElementById('myModalPengunduran').classList.add('hidden')">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">Ya, Saya Yakin</button>
                </div>
            </form>

        </div>

    </div>

    <div class="addModal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30 hidden"
        id="myModalPendaftaran" onclick="if (event.target === this) this.classList.add('hidden')">
        <div class="bg-white dark:bg-zinc-700 rounded-lg px-10 py-4 rounded-lg shadow-lg w-full max-w-xl">
            <h2 class="text-xl  font-semibold mb-4">Daftar Mahad</h2>

            {{-- <p class="text-gray-5mb-400 dark:text-gray-400 mb-2">Format pengajuan pengunduran diri</p>
            <a onclick="printDiv('formatPengajuan')" class="mbb-4">Download format</a> --}}
            <p class="text-gray-500 dark:text-gray-400 my-4">Apakah Anda yakin ingin mendaftarkan
                <strong>{{ $dataSiswa->nama }}</strong> dari Ma'had Nurul
                Huda ?
            </p>
            <form action="{{ route('pages.siswa.updateMahadStatus', $dataSiswa->id) }}" method="POST">
                @csrf
                @method('PUT')
                {{-- <label for="anak_mahad" class="block text-sm font-medium text-gray-400">Daftar Mahad
                            ?</label> --}}
                <input name="anak_mahad" id="anak_mahad" required value={{ true }} readonly hidden
                    class="mt-1 p-2 w-full border border-gray-300 rounded bg-white text-gray-900 dark:bg-zinc-800 dark:text-gray-200 dark:border-gray-600">

                </input>

                <div class="flex justify-end mt-2">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded mr-2"
                        onclick="document.getElementById('myModalPengunduran').classList.add('hidden')">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Ya, Saya Yakin</button>
                </div>
            </form>

        </div>

    </div>

    <div id="formatPengajuan" style="display: none;">
        <h1 class="text-2xl font-bold my-10" style="font-family: 'Times New Roman', Times, serif;">SURAT PENGUNDURAN
            DIRI</h1>
        <div class="items-start" style="font-family: 'Times New Roman', Times, serif;">
            <p class="text-xl  text-gray-500 dark:text-gray-400 flex items-start"> Yang bertanda tangan di bawah ini
                saya:</p>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Nama</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->nama_ayah }}</p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Tempat tanggal
                    lahir</p>
                <p class="text-xl dark:text-white ">: </p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Pekerjaan</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->pekerjaan_ayah }}</p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Alamat</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->alamat }}</p>
            </div>
        </div>

        <div class="items-start" style="font-family: 'Times New Roman', Times, serif;">
            <p class="text-xl  text-gray-500 dark:text-gray-400 flex items-start">Adalah orang tua / wali dari santri :
            </p>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Nama</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->nama }}</p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">No Induk Mahad
                </p>
                <p class="text-xl dark:text-white ">: </p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Tempat tanggal
                    lahir</p>
                <p class="text-xl dark:text-white ">: </p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">No Kamar</p>
                <p class="text-xl dark:text-white ">: </p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl text-s text-gray-500 dark:text-gray-400 mr-2 ml-10 w-44 items-start flex">Alamat</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->alamat }}</p>
            </div>
        </div>

        <p class="flex items-start text-gray-500 dark:text-gray-400 flex items-start text-left text-xl mb-4"
            style="font-family: 'Times New Roman', Times, serif;"> Dengan ini menyatakan bahwa santri tersebut di atas
            saya tarik pendidikannya dari MA’HAD
            NURUL HUDA MAN1 BLITAR karena alasan</p>

        <p class="flex items-start text-gray-500 dark:text-gray-400 flex items-start text-left text-xl"
            style="font-family: 'Times New Roman', Times, serif;"> Demikan surat pernyataan ini saya buat sebagai bukti
            pengunduran diri anak saya dari MA’HAD
            NURUL HUDA MAN 1 BLITAR</p>

        <div style="font-family: 'Times New Roman', Times, serif;"
            class="flex justify-between items-center mt-3 px-8 py-3">
            <div class="text-center">
                <h1 class="">Mengetahui,</h1>
                <h1 class="  mb-8 w-50"> Kepala Ma’had Nurul Huda MAN 1 Blitar</h1>
                <div class="py-7"></div>

                <h1 class="">Muhammad Faiz, S.Pd.I</h1>
            </div>
            <div class="text-center">
                <h1 class="">BLITAR, _______________</h1>
                <h1 class="  mb-8">Yang membuat pernyataa</h1>
                <div class="py-7"></div>

                <h1 class="">Muhyidin</h1>
            </div>
        </div>

    </div>

    <div id="formatPengajuanKeringanan" style="display: none;">
        <h1 class="text-2xl font-bold my-10" style="font-family: 'Times New Roman', Times, serif;">SURAT REKOMENDASI
        </h1>
        <div class="items-start" style="font-family: 'Times New Roman', Times, serif;">
            <p class="text-xl  text-gray-500 dark:text-gray-400 flex items-start"> Yang bertanda tangan di bawah ini:
            </p>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 w-60 items-start flex">Nama</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->nama_ayah }}</p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 w-60 items-start flex">Alamat</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->alamat }}</p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 w-60 items-start flex">No HP/WA</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->no_hp_wali }}</p>
            </div>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2 w-60 items-start flex">Hubungan dengan siswa
                </p>
                <p class="text-xl dark:text-white ">: Ayah</p>
            </div>
        </div>

        <div class="items-start mb-4" style="font-family: 'Times New Roman', Times, serif;">
            <p class="text-xl  text-gray-500 dark:text-gray-400 flex items-start">Adalah orang tua / wali dari :
            </p>
            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2  w-60 items-start flex">Nama</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->nama }}</p>
            </div>

            <div class="flex items-start mb-2">
                <p class="text-xl  text-gray-500 dark:text-gray-400 mr-2  w-60 items-start flex">Nosis</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->nis }} </p>
            </div>

            <div class="flex items-start mb-2">
                <p class="text-xl text-s text-gray-500 dark:text-gray-400 mr-2  w-60 items-start flex">Kelas</p>
                <p class="text-xl dark:text-white ">: {{ $dataSiswa->alamat }}</p>
            </div>
        </div>

        <p class="flex items-start text-gray-500 dark:text-gray-400 flex items-start text-left text-xl mb-4"
            style="font-family: 'Times New Roman', Times, serif;">
            Memohon keringanan pembayaran DPP sejumlah Rp _______________ Karena _____________
            ______________________________________ Demikian permohonan keringanan pembayaran kami ajukan, besar harapan
            kami untuk diterima. Atas perhatian bapak Ketua Komite MAN 1 Blitar disampaikan terimaksih.</p>

        <div style="font-family: 'Times New Roman', Times, serif;"
            class="flex justify-between items-center mt-3 px-8 py-3">
            <div class="text-center">
                <h1 class="">Mengetahui,</h1>
                <h1 class="  mb-8 w-50">Ketua Komite MAN 1 Blitar</h1>
                <div class="py-7"></div>

                <h1 class="">Imron Rosyadi</h1>
            </div>
            <div class="text-center">
                <h1 class="">BLITAR, _______________</h1>
                <h1 class="  mb-8">Hormat Saya</h1>
                <div class="py-7"></div>

                <h1 class="">_____________________</h1>
            </div>
        </div>

    </div>




    <script>
        function formatRupiah(angka) {
            value = angka.value.replace(/\D/g, "");

            if (value === "") {
                angka.value = "";
                return "";
            }


            let reverse = value.split('').reverse().join('');
            let formatted = reverse.match(/\d{1,3}/g).join('.').split('').reverse().join('');

            angka.value = formatted;
        }

        function exists($uri) {
            $ch = curl_init($uri);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return $code == 200;
        }

        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('image-preview');
                const previewDark = document.getElementById('image-preview-dark');
                preview.src = reader.result;
                previewDark.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
        document.addEventListener('DOMContentLoaded', function() {
            const copyButtons = document.querySelectorAll('button');

            copyButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const textToCopy = this.previousElementSibling.querySelector('p').innerText;
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        alert('Copied: ' + textToCopy);
                    }).catch(err => {
                        console.error('Error copying text: ', err);
                    });
                });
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
