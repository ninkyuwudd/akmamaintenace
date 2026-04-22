<?php

use App\Models\kelas;
use App\Models\siswa as ModelsSiswa;
use Livewire\Volt\Component;

new class extends Component {
    public function nextGrade()
    {
        $siswas = ModelsSiswa::where('status', 'aktif')->get();
        $kelas = kelas::all();
        foreach ($siswas as $siswa) {
            if ($siswa->kelas_id) {
                if ($siswa->kelas->tingkatan == 12) {
                    ModelsSiswa::where('id', $siswa->id)->update([
                        'status' => 'lulus',
                        // 'kelas_id' => null,
                    ]);
                } else {
                    $kelasBaru = $kelas
                        ->where('tingkatan', $siswa->kelas->tingkatan + 1)
                        ->where('kelas', $siswa->kelas->kelas)
                        ->first();
                    if (!$kelasBaru) {
                        $createKelas = kelas::create([
                            'tingkatan' => $siswa->kelas->tingkatan + 1,
                            'kelas' => $siswa->kelas->kelas,
                        ]);
                        $save = ModelsSiswa::where('id', $siswa->id)->update(['kelas_id' => $createKelas->id]);
                    } else {
                        $save = ModelsSiswa::where('id', $siswa->id)->update(['kelas_id' => $kelasBaru->id]);
                    }
                }
            }
        }

        return redirect()
            ->to(request()->header('Referer'))
            ->with([
                'success' => 'Siswa berhasil naik kelas',
                'action' => 'create',
            ]);
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')
    @if (session('success'))

        <div id="successAlert"
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md fixed top-4 right-4 z-50"
            role="alert">
            <div class="flex">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 20 20">
                        <path
                            d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z" />
                    </svg>
                </div>
                <div>
              
                        <p class="font-bold">Berhasil Menaikkan Data Kelas Siswa</p>
                  
                    <p class="text-sm">Pastikan data yang dimasukkan sudah benar</p>

                </div>
            </div>
        </div>
    @endif

        @php
            session()->forget('success');
        @endphp

        <x-template.failed-alert title="Siswa" />

        <x-settings.layout :heading="__('Naik Kelas')" :subheading="__('Tekan tombol di bawah untuk naik kelas')">


            <button onclick="showModal()"
                class="focus:outline-none text-white cursor-pointer bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M3.293 9.707a1 1 0 011.414 0L10 4.414l5.293 5.293a1 1 0 001.414-1.414l-6-6a1 1 0 00-1.414 0l-6 6a1 1 0 010 1.414z"
                        clip-rule="evenodd" />
                </svg>
                Naik Kelas</button>




            <div onclick="if (event.target === this) closeModal()" id="upSiswa"
                class="addModal hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-sm w-full">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Konfirmasi</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">Yakin akan menaikkan semua siswa ke kelas
                        berikutnya?</p>
                    <div class="flex justify-end space-x-2">
                        <button onclick="closeModal()"
                            class="px-4 py-2 text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-white">
                            Kembali
                        </button>
                        <button wire:click="nextGrade"
                            class="px-4 py-2 text-sm bg-green-600 hover:bg-green-700 text-white rounded-md">
                            Yakin
                        </button>
                    </div>
                </div>
            </div>


            <script>
                function showModal() {
                    document.getElementById('upSiswa').classList.remove('hidden');
                }

                function closeModal() {
                    document.getElementById('upSiswa').classList.add('hidden');
                }
                if (performance.getEntriesByType("navigation")[0].type === "back_forward") {
                    const alert = document.getElementById('successAlert');
                    if (alert) alert.style.display = 'none';
                }

                setTimeout(() => {
                    const alert = document.getElementById('successAlert');
                    if (alert) alert.style.display = 'none';
                }, 3000);
            </script>



        </x-settings.layout>
</section>
